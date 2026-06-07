<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShipmentWorkflowService
{
    protected array $allowedTransitions = [
        'booked'           => ['in_transit', 'cancelled'],
        'in_transit'       => ['out_for_delivery', 'returned', 'cancelled'],
        'out_for_delivery' => ['delivered', 'returned'],
        'delivered'        => [],
        'cancelled'        => [],
        'returned'         => [],
    ];

    public function __construct(protected AuditService $audit) {}

    public function canTransition(string $current, string $new): bool
    {
        return in_array($new, $this->allowedTransitions[$current] ?? []);
    }

    public function allowedNext(string $current): array
    {
        return $this->allowedTransitions[$current] ?? [];
    }

    public function create(array $data, User $createdBy): Shipment
    {
        return DB::transaction(function () use ($data, $createdBy) {
            do {
                $no = 'CMS-' . date('Y') . '-' . strtoupper(Str::random(8));
            } while (Shipment::where('consignment_no', $no)->exists());

            $shipment = Shipment::create(array_merge($data, [
                'consignment_no' => $no,
                'created_by'     => $createdBy->id,
                'status'         => 'booked',
            ]));

            ShipmentStatus::create([
                'shipment_id' => $shipment->id,
                'updated_by'  => $createdBy->id,
                'status'      => 'booked',
                'location'    => $shipment->origin_city,
                'remarks'     => 'Shipment booked successfully.',
                'status_time' => now(),
            ]);

            $this->audit->log($createdBy->id, 'shipment_created', $shipment->id, null,
                ['consignment_no' => $no, 'status' => 'booked']);

            return $shipment;
        });
    }

    public function updateStatus(Shipment $shipment, string $newStatus, User $updatedBy, string $location = '', string $remarks = ''): Shipment
    {
        if (!$this->canTransition($shipment->status, $newStatus)) {
            $allowed = implode(', ', $this->allowedNext($shipment->status));
            throw ValidationException::withMessages([
                'status' => "Cannot change from '{$shipment->status}' to '{$newStatus}'. Allowed: " . ($allowed ?: 'none') . ".",
            ]);
        }

        return DB::transaction(function () use ($shipment, $newStatus, $updatedBy, $location, $remarks) {
            $oldStatus = $shipment->status;

            $shipment->update([
                'status'       => $newStatus,
                'delivered_at' => $newStatus === 'delivered' ? now() : $shipment->delivered_at,
            ]);

            ShipmentStatus::create([
                'shipment_id' => $shipment->id,
                'updated_by'  => $updatedBy->id,
                'status'      => $newStatus,
                'location'    => $location ?: $shipment->destination_city,
                'remarks'     => $remarks ?: 'Status updated to ' . ucfirst(str_replace('_', ' ', $newStatus)) . '.',
                'status_time' => now(),
            ]);

            $this->audit->log($updatedBy->id, 'status_updated', $shipment->id,
                ['status' => $oldStatus], ['status' => $newStatus]);

            return $shipment->fresh();
        });
    }

    public function update(Shipment $shipment, array $data, User $updatedBy): Shipment
    {
        if (in_array($shipment->status, ['delivered', 'cancelled', 'returned'])) {
            throw ValidationException::withMessages([
                'status' => 'Cannot edit a shipment that is delivered, cancelled, or returned.',
            ]);
        }

        return DB::transaction(function () use ($shipment, $data, $updatedBy) {
            $before = $shipment->toArray();
            $shipment->update($data);
            $this->audit->log($updatedBy->id, 'shipment_updated', $shipment->id, $before, $shipment->fresh()->toArray());
            return $shipment->fresh();
        });
    }

    public function delete(Shipment $shipment, User $deletedBy): void
    {
        if (!in_array($shipment->status, ['booked', 'cancelled'])) {
            throw ValidationException::withMessages([
                'status' => 'Only booked or cancelled shipments can be deleted.',
            ]);
        }

        DB::transaction(function () use ($shipment, $deletedBy) {
            $this->audit->log($deletedBy->id, 'shipment_deleted', $shipment->id,
                ['consignment_no' => $shipment->consignment_no]);
            $shipment->delete();
        });
    }

    public function assignAgent(Shipment $shipment, int $agentId, User $assignedBy): Shipment
    {
        return DB::transaction(function () use ($shipment, $agentId, $assignedBy) {
            $old = ['agent_id' => $shipment->agent_id];
            $shipment->update(['agent_id' => $agentId]);
            $this->audit->log($assignedBy->id, 'agent_assigned', $shipment->id, $old, ['agent_id' => $agentId]);
            return $shipment->fresh();
        });
    }
}
