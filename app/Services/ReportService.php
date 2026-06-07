<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Filtered shipment report.
     *
     * Supported filters:
     *   date_from   string   Y-m-d
     *   date_to     string   Y-m-d
     *   agent_id    int
     *   status      string
     *   per_page    int      (0 = return all, no pagination)
     */
    public function shipmentReport(array $filters = [])
    {
        $query = Shipment::with([
            'sender:id,name,phone,email',
            'receiver:id,name,phone,email',
            'agent:id,branch_name,phone',
            'latestStatus',
        ])
        ->when($filters['date_from'] ?? null,
            fn (Builder $q) => $q->whereDate('created_at', '>=', $filters['date_from']))
        ->when($filters['date_to'] ?? null,
            fn (Builder $q) => $q->whereDate('created_at', '<=', $filters['date_to']))
        ->when($filters['agent_id'] ?? null,
            fn (Builder $q) => $q->where('agent_id', $filters['agent_id']))
        ->when($filters['status'] ?? null,
            fn (Builder $q) => $q->where('status', $filters['status']))
        ->when($filters['origin_city'] ?? null,
            fn (Builder $q) => $q->where('origin_city', $filters['origin_city']))
        ->when($filters['destination_city'] ?? null,
            fn (Builder $q) => $q->where('destination_city', $filters['destination_city']))
        ->orderByDesc('created_at');

        $perPage = (int) ($filters['per_page'] ?? 20);

        return $perPage > 0
            ? $query->paginate($perPage)
            : $query->get();
    }

    /**
     * Export-ready flat rows for CSV download.
     */
    public function shipmentExportRows(array $filters = []): Collection
{
    $filters['per_page'] = 0;

    return $this->shipmentReport($filters)->map(fn (Shipment $s) => [
        'Consignment #'      => $s->consignment_no,
        'Created At'         => $s->created_at->format('Y-m-d H:i'),
        'Sender Name'        => $s->sender?->name,
        'Sender Phone'       => "\t" . $s->sender?->phone,
        'Receiver Name'      => $s->receiver?->name,
        'Receiver Phone'     => "\t" . $s->receiver?->phone,
        'Origin City'        => $s->origin_city,
        'Destination City'   => $s->destination_city,
        'Weight'             => $s->weight . ' ' . $s->weight_unit,
        'Pieces'             => $s->pieces,
        'Shipment Type'      => ucfirst($s->shipment_type),
        'Charges (Rs.)'      => $s->charges,
        'COD Amount (Rs.)'   => $s->cod_amount,
        'Payment Type'       => ucfirst($s->payment_type),
        'Is Paid'            => $s->is_paid ? 'Yes' : 'No',
        'Status'             => ucwords(str_replace('_', ' ', $s->status)),
        'Agent'              => $s->agent?->branch_name ?? 'Unassigned',
        'Expected Delivery'  => optional($s->expected_delivery)->format('Y-m-d'),
        'Delivered At'       => optional($s->delivered_at)->format('Y-m-d H:i'),
    ]);
}
    /**
     * Revenue report grouped by day / week / month.
     *
     * @param  string  $groupBy  'day' | 'week' | 'month'
     */
    public function revenueReport(array $filters = [], string $groupBy = 'day'): Collection
    {
        $groupExpr = match ($groupBy) {
            'week'  => DB::raw("DATE_FORMAT(created_at, '%x-W%v') as period"),
            'month' => DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"),
            default => DB::raw("DATE(created_at) as period"),
        };

        return DB::table('shipments')
            ->select(
                $groupExpr,
                DB::raw('COUNT(*) as shipment_count'),
                DB::raw('SUM(charges) as total_charges'),
                DB::raw('SUM(cod_amount) as total_cod'),
                DB::raw('SUM(charges + cod_amount) as total_revenue'),
                DB::raw('AVG(charges) as avg_charges')
            )
            ->when($filters['date_from'] ?? null,
                fn ($q) => $q->whereDate('created_at', '>=', $filters['date_from']))
            ->when($filters['date_to'] ?? null,
                fn ($q) => $q->whereDate('created_at', '<=', $filters['date_to']))
            ->when($filters['agent_id'] ?? null,
                fn ($q) => $q->where('agent_id', $filters['agent_id']))
            ->when($filters['status'] ?? null,
                fn ($q) => $q->where('status', $filters['status']))
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    /**
     * Agent-level performance and revenue summary.
     */
    public function agentReport(array $filters = []): Collection
    {
        return User::where('role', 'agent')
            ->withCount([
                'shipments as total_shipments' => fn ($q) =>
                    $this->applyDateFilters($q, $filters),
                'shipments as delivered' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)->where('status', 'delivered'),
                'shipments as in_transit' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)->where('status', 'in_transit'),
                'shipments as returned' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)->where('status', 'returned'),
                'shipments as cancelled' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)->where('status', 'cancelled'),
            ])
            ->withSum(
                ['shipments as total_charges' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)],
                'charges'
            )
            ->withSum(
                ['shipments as total_cod' => fn ($q) =>
                    $this->applyDateFilters($q, $filters)],
                'cod_amount'
            )
            ->orderByDesc('total_charges')
            ->get()
            ->map(fn (User $agent) => [
                'agent_id'       => $agent->id,
                'agent_name'     => $agent->name,
                'agent_phone'    => $agent->phone,
                'agent_city'     => $agent->city,
                'total'          => $agent->total_shipments,
                'delivered'      => $agent->delivered,
                'in_transit'     => $agent->in_transit,
                'returned'       => $agent->returned,
                'cancelled'      => $agent->cancelled,
                'delivery_rate'  => $agent->total_shipments
                                    ? round(($agent->delivered / $agent->total_shipments) * 100, 1)
                                    : 0,
                'total_charges'  => $agent->total_charges  ?? 0,
                'total_cod'      => $agent->total_cod      ?? 0,
                'total_revenue'  => ($agent->total_charges ?? 0) + ($agent->total_cod ?? 0),
            ]);
    }

    /**
     * Delayed shipments report.
     */
    public function delayedReport(): Collection
    {
        return Shipment::with([
            'sender:id,name,phone',
            'receiver:id,name,phone',
            'agent:id,branch_name,phone',
            'latestStatus',
        ])
        ->whereNotNull('expected_delivery')
        ->whereDate('expected_delivery', '<', Carbon::today())
        ->whereNotIn('status', ['delivered', 'returned', 'cancelled'])
        ->orderBy('expected_delivery')
        ->get()
        ->map(fn (Shipment $s) => [
            'id'               => $s->id,
            'consignment_no'   => $s->consignment_no,
            'sender'           => $s->sender?->name,
            'receiver'         => $s->receiver?->name,
            'origin_city'      => $s->origin_city,
            'destination_city' => $s->destination_city,
            'agent'              => $s->agent?->branch_name ?? 'Unassigned',
            'current_status'   => $s->latestStatus?->status ?? $s->status,
            'expected_delivery'=> $s->expected_delivery->format('Y-m-d'),
            'delayed_by_days'  => Carbon::today()->diffInDays($s->expected_delivery),
        ]);
    }

    /**
     * Apply date filters to a shipment query.
     */
    protected function applyDateFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        return $query;
    }
}