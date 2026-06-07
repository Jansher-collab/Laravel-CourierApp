<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentStatus;
use App\Models\User;
use App\Notifications\ShipmentCreated;
use App\Notifications\ShipmentStatusUpdated;
use App\Notifications\ShipmentDelayed;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function __construct(
        protected AuditService $auditService
    ) {}

    public function onShipmentCreated(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver', 'agent']);

        if ($shipment->sender?->email) {
            $this->dispatchEmail(
                $shipment->sender,
                new ShipmentCreated($shipment)
            );
        }

        if ($shipment->receiver?->email) {
            $this->dispatchEmail(
                $shipment->receiver,
                new ShipmentCreated($shipment)
            );
        }

        if ($shipment->agent?->email) {
            $this->dispatchEmail(
                $shipment->agent,
                new ShipmentCreated($shipment)
            );
        }

        $this->auditService->log(
            auth()->id() ?? $shipment->created_by,
            'shipment_created',
            $shipment->id,
            null,
            [
                'consignment_no' => $shipment->consignment_no,
                'status'         => $shipment->status,
            ]
        );
    }

    public function onStatusUpdated(
        Shipment       $shipment,
        ShipmentStatus $newStatus,
        ?string        $previousStatus
    ): void {
        $shipment->loadMissing(['sender', 'receiver', 'agent']);

        if ($shipment->sender?->email) {
            $this->dispatchEmail(
                $shipment->sender,
                new ShipmentStatusUpdated($shipment, $newStatus)
            );
        }

        if ($shipment->receiver?->email) {
            $this->dispatchEmail(
                $shipment->receiver,
                new ShipmentStatusUpdated($shipment, $newStatus)
            );
        }

        $this->auditService->log(
            auth()->id(),
            'status_updated',
            $shipment->id,
            ['status' => $previousStatus],
            [
                'status'  => $newStatus->status,
                'remarks' => $newStatus->remarks,
            ]
        );
    }

    public function onShipmentDelayed(Shipment $shipment, int $delayedByDays): void
    {
        $shipment->loadMissing(['sender', 'receiver', 'agent']);

        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new ShipmentDelayed($shipment, $delayedByDays));

        if ($shipment->agent) {
            $this->dispatchEmail(
                $shipment->agent,
                new ShipmentDelayed($shipment, $delayedByDays)
            );
        }

        $this->auditService->log(
            null,
            'delay_alert_triggered',
            $shipment->id,
            null,
            ['delayed_by_days' => $delayedByDays]
        );
    }

    protected function dispatchEmail(object $notifiable, object $notification): void
    {
        try {
            $notifiable->notify($notification);
        } catch (\Throwable $e) {
            Log::error('NotificationService email failed', [
                'notifiable'   => get_class($notifiable),
                'notification' => get_class($notification),
                'error'        => $e->getMessage(),
            ]);
        }
    }
}