<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_shipments'       => Shipment::count(),
            'booked'                => Shipment::where('status', 'booked')->count(),
            'in_transit'            => Shipment::where('status', 'in_transit')->count(),
            'out_for_delivery'      => Shipment::where('status', 'out_for_delivery')->count(),
            'delivered'             => Shipment::where('status', 'delivered')->count(),
            'returned'              => Shipment::where('status', 'returned')->count(),
            'cancelled'             => Shipment::where('status', 'cancelled')->count(),
            'total_customers'       => Customer::count(),
            'total_agents'          => User::where('role', 'agent')->count(),
            'total_users'           => User::where('role', 'user')->count(),
        ];

        $recentShipments = Shipment::with(['sender', 'receiver', 'agent'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentShipments'));
    }
    public function agentPerformance()
{
    $agents = \App\Models\User::where('role', 'agent')->get();

    $data = $agents->map(function ($agent) {

        $total = $agent->shipments()->count();

        $delivered = $agent->shipments()
            ->where('status', 'delivered')
            ->count();

        $pending = $agent->shipments()
            ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
            ->count();

        $successRate = $total > 0
            ? round(($delivered / $total) * 100, 2)
            : 0;

        return [
            'agent_id' => $agent->id,
            'agent_name' => $agent->name,
            'total_shipments' => $total,
            'delivered' => $delivered,
            'pending' => $pending,
            'success_rate' => $successRate . '%',
        ];
    });

    return response()->json($data);
}
public function agentRevenue()
{
    $agents = \App\Models\User::where('role', 'agent')->get();

    $data = $agents->map(function ($agent) {

        $shipments = $agent->shipments()->get();

        $revenue = $shipments->sum('charges') + $shipments->sum('cod_amount');

        return [
            'agent_id' => $agent->id,
            'agent_name' => $agent->name,
            'total_shipments' => $shipments->count(),
            'revenue' => $revenue,
        ];
    });

    return response()->json($data);
}
public function deliveryTimeStats()
{
    $shipments = \App\Models\Shipment::whereNotNull('delivered_at')->get();

    $avgHours = $shipments->map(function ($s) {
        return $s->created_at->diffInHours($s->delivered_at);
    })->average();

    return response()->json([
        'average_delivery_hours' => round($avgHours, 2)
    ]);
}
public function delayedShipments()
{
    $data = \App\Models\Shipment::where('status', '!=', 'delivered')
        ->whereDate('expected_delivery', '<', now())
        ->get();

    return response()->json([
        'total_delayed' => $data->count(),
        'shipments' => $data
    ]);
}
}

