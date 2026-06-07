<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'consignment_no'      => $this->consignment_no,
            'status'              => $this->status,
            'status_badge_class'  => $this->getStatusBadgeClass(),

            // Origin & Destination
            'origin_city'         => $this->origin_city,
            'destination_city'    => $this->destination_city,
            'origin_address'      => $this->origin_address,
            'destination_address' => $this->destination_address,

            // Shipment Details
            'description'         => $this->description,
            'weight'              => $this->weight,
            'weight_unit'         => $this->weight_unit,
            'pieces'              => $this->pieces,
            'shipment_type'       => $this->shipment_type,
            'notes'               => $this->notes,

            // Financial
            'charges'             => $this->charges,
            'cod_amount'          => $this->cod_amount,
            'payment_type'        => $this->payment_type,
            'is_paid'             => $this->is_paid,

            // Dates
            'expected_delivery'   => optional($this->expected_delivery)->format('Y-m-d'),
            'delivered_at'        => optional($this->delivered_at)->format('Y-m-d H:i:s'),
            'created_at'          => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at'          => $this->updated_at->format('Y-m-d H:i:s'),

            // Flags
            'is_delayed'          => $this->isDelayed(),
            'is_delivered'        => $this->isDelivered(),

            // Relationships
            'sender' => $this->whenLoaded('sender', fn () => [
                'id'    => $this->sender->id,
                'name'  => $this->sender->name,
                'phone' => $this->sender->phone,
                'email' => $this->sender->email,
            ]),

            'receiver' => $this->whenLoaded('receiver', fn () => [
                'id'    => $this->receiver->id,
                'name'  => $this->receiver->name,
                'phone' => $this->receiver->phone,
                'email' => $this->receiver->email,
            ]),

            'agent' => $this->whenLoaded('agent', fn () => $this->agent ? [
               'id'          => $this->agent->id,
              'name'        => $this->agent->user?->name,
                'phone'       => $this->agent->phone,
                'city'        => $this->agent->city,
                'branch_name' => $this->agent->branch_name,
            ] : null),

            'latest_status' => $this->whenLoaded('latestStatus', fn () => $this->latestStatus ? [
                'status'      => $this->latestStatus->status,
                'location'    => $this->latestStatus->location,
                'remarks'     => $this->latestStatus->remarks,
                'status_time' => $this->latestStatus->status_time?->format('Y-m-d H:i:s'),
            ] : null),

            'statuses' => $this->whenLoaded('statuses',
                fn () => $this->statuses->map(fn ($s) => [
                    'id'          => $s->id,
                    'status'      => $s->status,
                    'location'    => $s->location,
                    'remarks'     => $s->remarks,
                    'status_time' => $s->status_time?->format('Y-m-d H:i:s'),
                    'updated_by'  => $s->updatedBy?->name ?? null,
                ])
            ),

            'sms_logs' => $this->whenLoaded('smsLogs',
                fn () => $this->smsLogs->map(fn ($s) => [
                    'phone'    => $s->phone,
                    'message'  => $s->message,
                    'status'   => $s->status,
                    'gateway'  => $s->gateway,
                    'sent_at'  => optional($s->sent_at)->format('Y-m-d H:i:s'),
                ])
            ),

            'email_logs' => $this->whenLoaded('emailLogs',
                fn () => $this->emailLogs->map(fn ($e) => [
                    'recipient_email' => $e->recipient_email,
                    'recipient_name'  => $e->recipient_name,
                    'subject'         => $e->subject,
                    'status'          => $e->status,
                    'created_at'      => $e->created_at->format('Y-m-d H:i:s'),
                ])
            ),
        ];
    }
}