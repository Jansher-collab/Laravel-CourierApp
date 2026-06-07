<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\User;

class DashboardService
{
    public function getStats()
    {
        return [
            'total_shipments' => Shipment::count(),

            'pending' => Shipment::where('status', 'pending')->count(),
            'in_transit' => Shipment::where('status', 'in_transit')->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
            'cancelled' => Shipment::where('status', 'cancelled')->count(),

            'total_agents' => User::where('role', 'agent')->count(),

            'cod_revenue' => Shipment::where('payment_type', 'cod')
                ->where('is_paid', true)
                ->sum('cod_amount'),

            'total_charges' => Shipment::sum('charges'),
        ];
    }
}