<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    /**
     * GET /api/v1/audit
     * Filters: action, user_id, shipment_id, date_from, date_to, per_page
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'action',
            'user_id',
            'shipment_id',
            'date_from',
            'date_to',
        ]);

        $logs = $this->auditService
            ->query($filters)
            ->paginate($request->per_page ?? 25);

        return response()->json($logs);
    }

    /**
     * GET /api/v1/audit/shipments/{shipment}
     * Full lifecycle audit trail for a specific shipment.
     */
    public function forShipment(Request $request, Shipment $shipment): JsonResponse
    {
        return response()->json(
            $this->auditService->forShipment(
                $shipment->id,
                $request->per_page ?? 20
            )
        );
    }

    /**
     * GET /api/v1/audit/users/{user}
     * All actions performed by a specific user.
     */
    public function forUser(Request $request, User $user): JsonResponse
    {
        return response()->json(
            $this->auditService->forUser(
                $user->id,
                $request->per_page ?? 20
            )
        );
    }
}