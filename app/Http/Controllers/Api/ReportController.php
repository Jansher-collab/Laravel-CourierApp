<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    /**
     * GET /api/v1/reports/shipments
     * Query params: date_from, date_to, agent_id, status,
     *               origin_city, destination_city, per_page, export=csv
     */
    public function shipments(Request $request): Response|JsonResponse
    {
        $filters = $request->only([
            'date_from',
            'date_to',
            'agent_id',
            'status',
            'origin_city',
            'destination_city',
            'per_page',
        ]);

        if ($request->export === 'csv') {
            return $this->csvResponse(
                $this->reportService->shipmentExportRows($filters),
                'shipments_report'
            );
        }

        return response()->json(
            $this->reportService->shipmentReport($filters)
        );
    }

    /**
     * GET /api/v1/reports/revenue
     * Query params: date_from, date_to, agent_id, status, group_by=day|week|month
     */
    public function revenue(Request $request): JsonResponse
    {
        $filters = $request->only([
            'date_from',
            'date_to',
            'agent_id',
            'status',
        ]);

        $groupBy = in_array($request->group_by, ['day', 'week', 'month'])
            ? $request->group_by
            : 'day';

        return response()->json([
            'group_by' => $groupBy,
            'filters'  => $filters,
            'data'     => $this->reportService->revenueReport($filters, $groupBy),
        ]);
    }

    /**
     * GET /api/v1/reports/agents
     * Query params: date_from, date_to, export=csv
     */
    public function agents(Request $request): Response|JsonResponse
    {
        $filters = $request->only([
            'date_from',
            'date_to',
        ]);

        $data = $this->reportService->agentReport($filters);

        if ($request->export === 'csv') {
            return $this->csvResponse($data, 'agents_report');
        }

        return response()->json(['data' => $data]);
    }

    /**
     * GET /api/v1/reports/delayed
     */
    public function delayed(): JsonResponse
    {
        return response()->json(
            $this->reportService->delayedReport()
        );
    }

    /**
     * Stream a collection as downloadable CSV response.
     */
    protected function csvResponse($rows, string $filename): Response
    {
        $rows = collect($rows);

        $csv = '';

        // Headers row
        if ($rows->isNotEmpty()) {
            $csv .= implode(',', array_keys((array) $rows->first())) . "\n";
        }

        // Data rows
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(
                fn ($value) => '"' . str_replace('"', '""', $value ?? '') . '"',
                array_values((array) $row)
            )) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '_' . now()->format('Ymd_His') . '.csv"',
        ]);
    }
}