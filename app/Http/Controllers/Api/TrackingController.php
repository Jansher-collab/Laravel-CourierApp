<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrackingResource;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;

class TrackingController extends Controller
{
    /**
     * GET /api/v1/track/{consignment_no}
     *
     * Public endpoint — no auth required.
     * Returns shipment details + full status timeline.
     */
    public function show(string $consignmentNo): JsonResponse
    {
        $shipment = Shipment::with([
    'sender:id,name,phone',
    'receiver:id,name,phone',
    'agent:id,user_id,phone,city,branch_name',
    'agent.user:id,name',
    'statuses' => fn ($q) => $q->orderBy('status_time'),
])

        ->where('consignment_no', $consignmentNo)
        ->first();

        if (!$shipment) {
            return response()->json([
                'message' => 'Shipment not found. Please check your consignment number.',
            ], 404);
        }

        return response()->json(new TrackingResource($shipment));
    }
}