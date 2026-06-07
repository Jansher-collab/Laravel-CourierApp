<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * GET /api/v1/analytics/dashboard
     */
    public function dashboard(): JsonResponse
    {
        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return response()->json([
            'shipments' => [
                'total'      => Shipment::count(),
                'today'      => Shipment::whereDate('created_at', $today)->count(),
                'this_month' => Shipment::where('created_at', '>=', $thisMonth)->count(),
                'by_status'  => Shipment::select('status', DB::raw('count(*) as count'))
                                    ->groupBy('status')
                                    ->pluck('count', 'status'),
            ],
            'users' => [
                'total_agents'    => User::where('role', 'agent')->where('is_active', true)->count(),
                'total_customers' => Customer::where('is_active', true)->count(),
                'total_users'     => User::count(),
            ],
            'revenue' => [
                'total_charges'      => Shipment::sum('charges'),
                'total_cod'          => Shipment::sum('cod_amount'),
                'this_month_charges' => Shipment::where('created_at', '>=', $thisMonth)->sum('charges'),
            ],
            'delayed_count' => Shipment::whereNotNull('expected_delivery')
                ->whereDate('expected_delivery', '<', $today)
                ->whereNotIn('status', ['delivered', 'returned', 'cancelled'])
                ->count(),
        ]);
    }

    /**
     * GET /api/v1/analytics/agent-performance
     * Query params: date_from, date_to
     */
    public function agentPerformance(Request $request): JsonResponse
    {
        $from = $request->date_from
            ? Carbon::parse($request->date_from)
            : Carbon::now()->subDays(30);

        $to = $request->date_to
            ? Carbon::parse($request->date_to)
            : Carbon::now();

        $agents = User::where('role', 'agent')
            ->where('is_active', true)
            ->with(['shipments' => fn ($q) =>
                $q->whereBetween('created_at', [$from, $to])
            ])
            ->get()
            ->map(function (User $agent) use ($from, $to) {
                $shipments = $agent->shipments;
                $delivered = $shipments->where('status', 'delivered');
                $returned  = $shipments->where('status', 'returned');
                $cancelled = $shipments->where('status', 'cancelled');
                $pending   = $shipments->whereNotIn('status', [
                    'delivered', 'returned', 'cancelled'
                ]);

                $avgDeliveryDays = $delivered
                    ->filter(fn ($s) => $s->delivered_at && $s->created_at)
                    ->avg(fn ($s) => $s->created_at->diffInDays($s->delivered_at));

                return [
                    'agent_id'          => $agent->id,
                    'agent_name'        => $agent->name,
                    'agent_phone'       => $agent->phone,
                    'agent_city'        => $agent->city,
                    'total_assigned'    => $shipments->count(),
                    'delivered'         => $delivered->count(),
                    'returned'          => $returned->count(),
                    'cancelled'         => $cancelled->count(),
                    'pending'           => $pending->count(),
                    'delivery_rate'     => $shipments->count()
                                          ? round(($delivered->count() / $shipments->count()) * 100, 1)
                                          : 0,
                    'avg_delivery_days' => $avgDeliveryDays
                                          ? round($avgDeliveryDays, 1)
                                          : null,
                ];
            });

        return response()->json([
            'period' => [
                'from' => $from->toDateString(),
                'to'   => $to->toDateString(),
            ],
            'data' => $agents,
        ]);
    }

    /**
     * GET /api/v1/analytics/agent-revenue
     * Query params: date_from, date_to
     */
    public function agentRevenue(Request $request): JsonResponse
    {
        $from = $request->date_from
            ? Carbon::parse($request->date_from)
            : Carbon::now()->subDays(30);

        $to = $request->date_to
            ? Carbon::parse($request->date_to)
            : Carbon::now();

        $data = DB::table('shipments')
            ->join('users', 'shipments.agent_id', '=', 'users.id')
            ->select(
                'users.id as agent_id',
                'users.name as agent_name',
                'users.phone as agent_phone',
                'users.city as agent_city',
                DB::raw('COUNT(shipments.id) as total_shipments'),
                DB::raw('SUM(shipments.charges) as total_charges'),
                DB::raw('SUM(shipments.cod_amount) as total_cod'),
                DB::raw('SUM(shipments.charges + shipments.cod_amount) as total_revenue'),
                DB::raw('AVG(shipments.charges) as avg_charges'),
                DB::raw('SUM(CASE WHEN shipments.status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('SUM(CASE WHEN shipments.status = "returned" THEN 1 ELSE 0 END) as returned')
            )
            ->whereBetween('shipments.created_at', [$from, $to])
            ->where('users.role', 'agent')
            ->groupBy(
                'users.id',
                'users.name',
                'users.phone',
                'users.city'
            )
            ->orderByDesc('total_revenue')
            ->get();

        return response()->json([
            'period' => [
                'from' => $from->toDateString(),
                'to'   => $to->toDateString(),
            ],
            'data' => $data,
        ]);
    }

    /**
     * GET /api/v1/analytics/delayed-shipments
     */
    public function delayedShipments(): JsonResponse
    {
        $delayed = Shipment::with([
            'sender:id,name,phone',
            'receiver:id,name,phone',
            'agent:id,name,phone',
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
            'sender_phone'     => $s->sender?->phone,
            'receiver'         => $s->receiver?->name,
            'receiver_phone'   => $s->receiver?->phone,
            'origin_city'      => $s->origin_city,
            'destination_city' => $s->destination_city,
            'agent'            => $s->agent?->name ?? 'Unassigned',
            'agent_phone'      => $s->agent?->phone ?? null,
            'current_status'   => $s->latestStatus?->status ?? $s->status,
            'expected_delivery'=> $s->expected_delivery->format('Y-m-d'),
            'delayed_by_days'  => (int) Carbon::today()->diffInDays($s->expected_delivery),
        ]);

        return response()->json([
            'count' => $delayed->count(),
            'data'  => $delayed,
        ]);
    }
}