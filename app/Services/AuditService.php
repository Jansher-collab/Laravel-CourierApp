<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;

class AuditService
{
    /**
     * Persist an activity log entry.
     *
     * @param  int|null    $userId      Who performed the action (null = system)
     * @param  string      $action      e.g. shipment_created, status_updated
     * @param  int|null    $shipmentId  Target shipment
     * @param  array|null  $before      State before action
     * @param  array|null  $after       State after action
     * @param  array       $meta        Any extra context
     */
    public function log(
        ?int   $userId,
        string $action,
        ?int   $shipmentId = null,
        ?array $before     = null,
        ?array $after      = null,
        array  $meta       = []
    ): void {
        try {
            ActivityLog::create([
                'user_id'      => $userId,
                'action'       => $action,
                'shipment_id'  => $shipmentId,
                'before'       => $before ? json_encode($before) : null,
                'after'        => $after  ? json_encode($after)  : null,
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'meta'         => !empty($meta) ? json_encode($meta) : null,
                'performed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Audit failure must NEVER break the main request
            Log::error('AuditService::log failed', [
                'action'      => $action,
                'shipment_id' => $shipmentId,
                'error'       => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get paginated logs for a specific shipment lifecycle.
     */
    public function forShipment(int $shipmentId, int $perPage = 20)
    {
        return ActivityLog::with('user')
            ->where('shipment_id', $shipmentId)
            ->orderByDesc('performed_at')
            ->paginate($perPage);
    }

    /**
     * Get paginated logs for a specific user.
     */
    public function forUser(int $userId, int $perPage = 20)
    {
        return ActivityLog::with('user')
            ->where('user_id', $userId)
            ->orderByDesc('performed_at')
            ->paginate($perPage);
    }

    /**
     * Filtered query builder for admin audit log view.
     */
    public function query(array $filters = [])
    {
        $query = ActivityLog::with(['user', 'shipment']);

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['shipment_id'])) {
            $query->where('shipment_id', $filters['shipment_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('performed_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('performed_at', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('performed_at');
    }
}