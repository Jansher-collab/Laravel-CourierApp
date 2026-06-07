<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Shipment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get agent record
        $agentRecord = Agent::where('user_id', $user->id)->first();

        $shipments = collect();
        $totalShipments = 0;
        $delivered = 0;
        $pending = 0;

        if ($agentRecord) {
            $shipments = Shipment::with(['sender', 'receiver', 'latestStatus'])
                ->where('agent_id', $agentRecord->id)
                ->orderByDesc('created_at')
                ->take(10)
                ->get();

            $totalShipments = Shipment::where('agent_id', $agentRecord->id)->count();
            $delivered      = Shipment::where('agent_id', $agentRecord->id)->where('status', 'delivered')->count();
            $pending        = Shipment::where('agent_id', $agentRecord->id)->whereNotIn('status', ['delivered', 'cancelled', 'returned'])->count();
        }

        return view('agent.dashboard', compact('shipments', 'totalShipments', 'delivered', 'pending'));
    }
}