<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Shipment;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reports) {}

    // ─── Report index page ────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'agent_id', 'status', 'origin_city', 'destination_city']);

        $shipments = $this->reports->shipmentReport(array_merge($filters, ['per_page' => 20]));
        $agents    = Agent::where('is_active', true)->orderBy('branch_name')->get();
        $cities    = Shipment::selectRaw('origin_city as city')->distinct()
                        ->pluck('city')->merge(
                            Shipment::selectRaw('destination_city as city')->distinct()->pluck('city')
                        )->unique()->sort()->values();

        $summary = [
            'total'            => Shipment::count(),
            'delivered'        => Shipment::where('status', 'delivered')->count(),
            'in_transit'       => Shipment::where('status', 'in_transit')->count(),
            'returned'         => Shipment::where('status', 'returned')->count(),
            'cancelled'        => Shipment::where('status', 'cancelled')->count(),
            'total_charges'    => Shipment::sum('charges'),
            'total_cod'        => Shipment::sum('cod_amount'),
        ];

        return view('admin.reports.index', compact('shipments', 'agents', 'cities', 'summary', 'filters'));
    }

    // ─── Export CSV ───────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:shipments,revenue,agents,delayed',
            'date_from'   => 'nullable|date',
            'date_to'     => 'nullable|date|after_or_equal:date_from',
            'agent_id'    => 'nullable|exists:agents,id',
            'status'      => 'nullable|string',
        ]);

        $filters = $request->only(['date_from', 'date_to', 'agent_id', 'status', 'origin_city', 'destination_city']);
        $type    = $request->export_type;

        $rows     = match ($type) {
            'shipments' => $this->reports->shipmentExportRows($filters),
            'revenue'   => $this->reports->revenueReport($filters),
            'agents'    => $this->reports->agentReport($filters),
            'delayed'   => $this->reports->delayedReport(),
        };

        $filename = $type . '_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');

            $firstRow = $rows->first();
            if ($firstRow) {
                // Write header row from array keys
                fputcsv($handle, is_array($firstRow) ? array_keys($firstRow) : array_keys((array) $firstRow));
            }

            foreach ($rows as $row) {
                fputcsv($handle, is_array($row) ? $row : (array) $row);
            }

            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }

    // ─── Revenue report page ──────────────────────────────────────────────────

    public function revenue(Request $request)
    {
        $filters  = $request->only(['date_from', 'date_to', 'agent_id']);
        $groupBy  = $request->get('group_by', 'day');
        $revenue  = $this->reports->revenueReport($filters, $groupBy);
        $agents   = Agent::where('is_active', true)->orderBy('branch_name')->get();

        return view('admin.reports.revenue', compact('revenue', 'agents', 'filters', 'groupBy'));
    }

    // ─── Agent performance page ───────────────────────────────────────────────

    public function agents(Request $request)
    {
        $filters   = $request->only(['date_from', 'date_to']);
        $agentData = $this->reports->agentReport($filters);

        return view('admin.reports.agents', compact('agentData', 'filters'));
    }

    // ─── Delayed shipments page ───────────────────────────────────────────────

    public function delayed()
    {
        $delayed = $this->reports->delayedReport();
        return view('admin.reports.delayed', compact('delayed'));
    }
}
