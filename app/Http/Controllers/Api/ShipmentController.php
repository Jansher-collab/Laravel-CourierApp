<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Models\ShipmentStatus;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShipmentController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService,
        protected AuditService        $auditService
    ) {}

    /**
     * GET /api/v1/shipments
     * Filters: status, agent_id, date_from, date_to, origin_city,
     *          destination_city, search, per_page
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Shipment::with([
    'sender:id,name,phone,email',
    'receiver:id,name,phone,email',
    'agent:id,user_id,phone,city,branch_name',
    'agent.user:id,name',
    'latestStatus',
])
        ->when($request->status, fn ($q) =>
            $q->where('status', $request->status))
        ->when($request->agent_id, fn ($q) =>
            $q->where('agent_id', $request->agent_id))
        ->when($request->origin_city, fn ($q) =>
            $q->where('origin_city', $request->origin_city))
        ->when($request->destination_city, fn ($q) =>
            $q->where('destination_city', $request->destination_city))
        ->when($request->date_from, fn ($q) =>
            $q->whereDate('created_at', '>=', $request->date_from))
        ->when($request->date_to, fn ($q) =>
            $q->whereDate('created_at', '<=', $request->date_to))
        ->when($request->search, fn ($q) =>
            $q->where('consignment_no', 'like', "%{$request->search}%"))
        ->orderByDesc('created_at');

        // Agents only see their own shipments
if ($request->user()->role === 'agent') {
    $agentRecord = \App\Models\Agent::where('user_id', $request->user()->id)->first();
    if ($agentRecord) {
        $query->where('agent_id', $agentRecord->id);
    } else {
        $query->whereRaw('1 = 0'); // No agent record — return empty
    }
}

        return ShipmentResource::collection(
            $query->paginate($request->per_page ?? 15)
        );
    }

    /**
     * POST /api/v1/shipments
     */
    public function store(Request $request): JsonResponse
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $data = $request->validate([
            'sender_customer_id'   => ['required', 'exists:customers,id'],
            'receiver_customer_id' => ['required', 'exists:customers,id'],
            'agent_id'             => ['nullable', 'exists:agents,id'],
            'description'          => ['nullable', 'string'],
            'weight'               => ['required', 'numeric', 'min:0.01'],
            'weight_unit'          => ['required', 'in:kg,g,lbs'],
            'pieces'               => ['required', 'integer', 'min:1'],
            'shipment_type'        => ['required', 'string'],
            'origin_city'          => ['required', 'string'],
            'destination_city'     => ['required', 'string'],
            'origin_address'       => ['nullable', 'string'],
            'destination_address'  => ['nullable', 'string'],
            'charges'              => ['required', 'numeric', 'min:0'],
            'cod_amount'           => ['nullable', 'numeric', 'min:0'],
            'payment_type'         => ['required', 'in:prepaid,cod,credit'],
            'is_paid'              => ['boolean'],
            'expected_delivery'    => ['nullable', 'date', 'after:today'],
            'notes'                => ['nullable', 'string'],
        ]);

        $data['created_by']     = $request->user()->id;
        $data['status']         = 'booked';
        $data['consignment_no'] = $this->generateConsignmentNo();

        $shipment = Shipment::create($data);

        // Initial status entry
        ShipmentStatus::create([
            'shipment_id' => $shipment->id,
            'updated_by'  => $request->user()->id,
            'status'      => 'booked',
            'location'    => $shipment->origin_city,
            'remarks'     => 'Shipment booked successfully.',
            'status_time' => now(),
        ]);

        // Trigger notifications
        $this->notificationService->onShipmentCreated($shipment);

        return response()->json(
    new ShipmentResource($shipment->load([
        'sender', 'receiver', 'agent', 'agent.user', 'latestStatus'
    ])),
    201
    );
    }

    /**
     * GET /api/v1/shipments/{shipment}
     */
    public function show(Request $request, Shipment $shipment): JsonResponse
{
    // Agent can only view their own shipments
    if ($request->user()->role === 'agent') {
        $agentRecord = \App\Models\Agent::where('user_id', $request->user()->id)->first();
        if (!$agentRecord || $shipment->agent_id !== $agentRecord->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
    }

    return response()->json(
        new ShipmentResource($shipment->load([
            'sender', 'receiver', 'agent', 'agent.user',
            'statuses', 'latestStatus',
            'emailLogs', 'smsLogs',
        ]))
    );
}
    /**
     * PUT /api/v1/shipments/{shipment}
     */
    public function update(Request $request, Shipment $shipment): JsonResponse
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $data = $request->validate([
            'description'         => ['nullable', 'string'],
            'weight'              => ['nullable', 'numeric', 'min:0.01'],
            'weight_unit'         => ['nullable', 'in:kg,g,lbs'],
            'pieces'              => ['nullable', 'integer', 'min:1'],
            'charges'             => ['nullable', 'numeric', 'min:0'],
            'cod_amount'          => ['nullable', 'numeric', 'min:0'],
            'payment_type'        => ['nullable', 'in:prepaid,cod,credit'],
            'is_paid'             => ['boolean'],
            'expected_delivery'   => ['nullable', 'date'],
            'origin_address'      => ['nullable', 'string'],
            'destination_address' => ['nullable', 'string'],
            'notes'               => ['nullable', 'string'],
            'agent_id'            => ['nullable', 'exists:users,id'],
        ]);

        $before = $shipment->only(array_keys($data));
        $shipment->update($data);

        $this->auditService->log(
            $request->user()->id,
            'shipment_updated',
            $shipment->id,
            $before,
            $data
        );

        return response()->json(
            new ShipmentResource($shipment->fresh([
                'sender', 'receiver', 'agent', 'latestStatus'
            ]))
        );
    }

    /**
     * POST /api/v1/shipments/{shipment}/status
     */
    public function updateStatus(Request $request, Shipment $shipment): JsonResponse
    {
        $data = $request->validate([
            'status'   => ['required', 'in:booked,in_transit,out_for_delivery,delivered,returned,cancelled'],
            'location' => ['nullable', 'string', 'max:255'],
            'remarks'  => ['nullable', 'string', 'max:500'],
        ]);

        $previousStatus = $shipment->status;

        // Create status record
        $newStatus = ShipmentStatus::create([
            'shipment_id' => $shipment->id,
            'updated_by'  => $request->user()->id,
            'status'      => $data['status'],
            'location'    => $data['location'] ?? null,
            'remarks'     => $data['remarks']  ?? null,
            'status_time' => now(),
        ]);

        // Update shipment current status
        $shipment->update([
            'status'       => $data['status'],
            'delivered_at' => $data['status'] === 'delivered' ? now() : $shipment->delivered_at,
        ]);

        // Trigger notifications
        $this->notificationService->onStatusUpdated(
            $shipment,
            $newStatus,
            $previousStatus
        );

        return response()->json([
            'message' => 'Status updated successfully.',
            'status'  => $newStatus,
        ]);
    }

    /**
     * POST /api/v1/shipments/{shipment}/assign
     */
    public function assignAgent(Request $request, Shipment $shipment): JsonResponse
{
    if ($request->user()->role !== 'admin') {
        return response()->json(['message' => 'Forbidden.'], 403);
    }

    $data = $request->validate([
        'agent_id' => ['required', 'exists:agents,id'],
    ]);

    $agent = \App\Models\Agent::with('user')->findOrFail($data['agent_id']);

    if (!$agent->is_active) {
        return response()->json([
            'message' => 'Selected agent is not active.',
        ], 422);
    }

    $before = ['agent_id' => $shipment->agent_id];
    $shipment->update(['agent_id' => $agent->id]);

    $this->auditService->log(
        $request->user()->id,
        'agent_assigned',
        $shipment->id,
        $before,
        ['agent_id' => $agent->id]
    );

    return response()->json([
        'message' => "Shipment assigned to {$agent->user->name} successfully.",
    ]);
}
    /**
     * Generate a unique consignment number.
     */
    protected function generateConsignmentNo(): string
    {
        do {
            $number = 'CN-' . strtoupper(substr(uniqid(), -6)) . '-' . now()->format('ymd');
        } while (Shipment::where('consignment_no', $number)->exists());

        return $number;
    }
}