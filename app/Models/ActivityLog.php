<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'shipment_id',
        'before',
        'after',
        'ip_address',
        'user_agent',
        'meta',
        'performed_at',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────

    public function getBeforeAttribute(?string $value): ?array
    {
        return $value ? json_decode($value, true) : null;
    }

    public function getAfterAttribute(?string $value): ?array
    {
        return $value ? json_decode($value, true) : null;
    }

    public function getMetaAttribute(?string $value): ?array
    {
        return $value ? json_decode($value, true) : null;
    }

    // ─── Scopes ───────────────────────────────────────────────────────────

    public function scopeForAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForShipment($query, int $shipmentId)
    {
        return $query->where('shipment_id', $shipmentId);
    }
}