<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // Basic Info
            'consignment_no'      => $this->consignment_no,
            'status'              => $this->status,
            'status_badge_class'  => $this->getStatusBadgeClass(),

            // Route
            'origin_city'         => $this->origin_city,
            'destination_city'    => $this->destination_city,
            'origin_address'      => $this->origin_address,
            'destination_address' => $this->destination_address,

            // Shipment Details
            'shipment_type'       => $this->shipment_type,
            'weight'              => $this->weight,
            'weight_unit'         => $this->weight_unit,
            'pieces'              => $this->pieces,
            'description'         => $this->description,

            // Dates
            'expected_delivery'   => optional($this->expected_delivery)->format('d M Y'),
            'delivered_at'        => optional($this->delivered_at)->format('d M Y h:i A'),
            'booked_at'           => $this->created_at->format('d M Y h:i A'),

            // Flags
            'is_delayed'          => $this->isDelayed(),
            'is_delivered'        => $this->isDelivered(),

            // Sender (limited info for public)
            'sender' => $this->whenLoaded('sender', fn () => [
                'name'  => $this->sender?->name,
                'city'  => $this->sender?->city ?? $this->origin_city,
            ]),

            // Receiver (limited info for public)
            'receiver' => $this->whenLoaded('receiver', fn () => [
                'name'  => $this->receiver?->name,
                'city'  => $this->receiver?->city ?? $this->destination_city,
            ]),

            // Agent (limited info for public)
            'agent' => $this->whenLoaded('agent', fn () => $this->agent ? [
    'name'        => $this->agent->user?->name,
    'city'        => $this->agent->city,
    'branch_name' => $this->agent->branch_name,
] : null),

            // Full tracking timeline
            'timeline' => $this->whenLoaded('statuses',
                fn () => $this->statuses->map(fn ($s) => [
                    'status'      => $s->status,
                    'location'    => $s->location,
                    'remarks'     => $s->remarks,
                    'status_time' => $s->status_time?->format('d M Y h:i A'),
                ])
            ),
        ];
    }
}