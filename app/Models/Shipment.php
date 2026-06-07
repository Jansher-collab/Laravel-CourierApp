<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'consignment_no',
        'sender_customer_id',
        'receiver_customer_id',
        'agent_id',
        'created_by',
        'description',
        'weight',
        'weight_unit',
        'pieces',
        'shipment_type',
        'origin_city',
        'destination_city',
        'origin_address',
        'destination_address',
        'charges',
        'cod_amount',
        'payment_type',
        'is_paid',
        'status',
        'expected_delivery',
        'delivered_at',
        'notes',
    ];

    protected $casts = [
        'is_paid'           => 'boolean',
        'expected_delivery' => 'date',
        'delivered_at'      => 'datetime',
        'weight'            => 'decimal:2',
        'charges'           => 'decimal:2',
        'cod_amount'        => 'decimal:2',
    ];

    // ─── Relationships ────────────────────────────────────────────────────

    public function sender()
    {
        return $this->belongsTo(Customer::class, 'sender_customer_id');
    }

    public function receiver()
    {
        return $this->belongsTo(Customer::class, 'receiver_customer_id');
    }

    public function agent()
    {
        return $this->belongsTo(\App\Models\Agent::class, 'agent_id');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statuses()
    {
        return $this->hasMany(ShipmentStatus::class)->orderBy('status_time');
    }

    public function latestStatus()
    {
        return $this->hasOne(ShipmentStatus::class)->latestOfMany('status_time');
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────

    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public function isBooked(): bool
    {
        return $this->status === 'booked';
    }

    public function isDelayed(): bool
    {
        return $this->expected_delivery
            && $this->expected_delivery->isPast()
            && !$this->isDelivered();
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'booked'           => 'badge bg-primary',
            'in_transit'       => 'badge bg-warning',
            'out_for_delivery' => 'badge bg-info',
            'delivered'        => 'badge bg-success',
            'returned'         => 'badge bg-secondary',
            'cancelled'        => 'badge bg-danger',
            default            => 'badge bg-secondary',
        };
    }
}