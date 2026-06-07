<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\User;

class ShipmentAssignmentService
{
    public function assignAgent(Shipment $shipment, int $agentId)
    {
        $agent = User::where('id', $agentId)
            ->where('role', 'agent')
            ->first();

        if (!$agent) {
            throw new \Exception("Invalid agent selected.");
        }

        $shipment->update([
            'agent_id' => $agent->id
        ]);

        return $shipment;
    }
}