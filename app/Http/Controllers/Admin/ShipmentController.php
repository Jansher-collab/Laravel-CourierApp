<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Customer;
use App\Models\Shipment;
use App\Services\ShipmentWorkflowService;
use Illuminate\Http\Request;
use App\Services\EmailService;

class ShipmentController extends Controller
{
    public function __construct(
    protected ShipmentWorkflowService $workflow,
    protected EmailService            $email
) {}

    // ─── List ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Shipment::with(['sender', 'receiver', 'agent', 'createdBy', 'latestStatus']);

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('consignment_no', 'like', "%{$term}%")
                  ->orWhereHas('sender', fn ($s) => $s->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"))
                  ->orWhereHas('receiver', fn ($r) => $r->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('city')) {
            $query->where(function ($q) use ($request) {
                $q->where('origin_city', $request->city)
                  ->orWhere('destination_city', $request->city);
            });
        }

        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereDate('created_at', '>=', $request->from)
                  ->whereDate('created_at', '<=', $request->to);
        }

        $shipments = $query->latest()->paginate(15)->withQueryString();
        $agents    = Agent::where('is_active', true)->orderBy('branch_name')->get();
        $cities    = Shipment::selectRaw('origin_city as city')->distinct()
                        ->pluck('city')->merge(
                            Shipment::selectRaw('destination_city as city')->distinct()->pluck('city')
                        )->unique()->sort()->values();

        return view('admin.shipments.index', compact('shipments', 'agents', 'cities'));
    }

    // ─── Create ───────────────────────────────────────────────────────────────

    public function create()
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $agents    = Agent::where('is_active', true)->orderBy('branch_name')->get();
        return view('admin.shipments.create', compact('customers', 'agents'));
    }

   public function store(Request $request)
{
    $data = $this->validateShipment($request);
    $shipment = $this->workflow->create($data, auth()->user());

    // Email — silent failure
try {
    $this->email->sendShipmentCreated($shipment->load(['sender', 'receiver']));
} catch (\Throwable) {}

    return redirect()->route('admin.shipments.show', $shipment)
        ->with('success', "Shipment created. Consignment No: {$shipment->consignment_no}");
}
    // ─── Show ─────────────────────────────────────────────────────────────────

    public function show(Shipment $shipment)
    {
        $shipment->load(['sender', 'receiver', 'agent', 'createdBy', 'statuses.updatedBy', 'emailLogs']);
        $allowedStatuses = $this->workflow->allowedNext($shipment->status);
        $agents          = Agent::where('is_active', true)->orderBy('branch_name')->get();

        return view('admin.shipments.show', compact('shipment', 'allowedStatuses', 'agents'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────

    public function edit(Shipment $shipment)
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $agents    = Agent::where('is_active', true)->orderBy('branch_name')->get();
        return view('admin.shipments.edit', compact('shipment', 'customers', 'agents'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $data = $this->validateShipment($request);
        $this->workflow->update($shipment, $data, auth()->user());

        return redirect()->route('admin.shipments.show', $shipment)
            ->with('success', 'Shipment updated successfully.');
    }

    // ─── Delete ───────────────────────────────────────────────────────────────

    public function destroy(Shipment $shipment)
    {
        $no = $shipment->consignment_no;
        $this->workflow->delete($shipment, auth()->user());

        return redirect()->route('admin.shipments.index')
            ->with('success', "Shipment {$no} deleted.");
    }

    // ─── Update Status ────────────────────────────────────────────────────────

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status'   => 'required|in:booked,in_transit,out_for_delivery,delivered,returned,cancelled',
            'location' => 'nullable|string|max:255',
            'remarks'  => 'nullable|string|max:1000',
        ]);

        $updated = $this->workflow->updateStatus(
            $shipment,
            $request->status,
            auth()->user(),
            $request->location ?? '',
            $request->remarks  ?? ''
        );

    try {
    $loaded = $updated->load(['sender', 'receiver']);
    if ($updated->status === 'delivered') {
        $this->email->sendDelivered($loaded);
    } else {
        $this->email->sendStatusUpdate($loaded);
    }
} catch (\Throwable) {}

        return redirect()->back()->with('success', 'Status updated and notifications sent.');
    }

    // ─── Assign Agent ─────────────────────────────────────────────────────────

    public function assignAgent(Request $request, Shipment $shipment)
    {
        $request->validate(['agent_id' => 'required|exists:agents,id']);
        $this->workflow->assignAgent($shipment, $request->agent_id, auth()->user());

        return back()->with('success', 'Agent assigned successfully.');
    }

    
    // ─── Print ────────────────────────────────────────────────────────────────

    public function print(Shipment $shipment)
    {
        $shipment->load(['sender', 'receiver', 'agent', 'createdBy', 'statuses.updatedBy']);
        return view('admin.shipments.print', compact('shipment'));
    }

    // ─── Validation ───────────────────────────────────────────────────────────

    protected function validateShipment(Request $request): array
    {
        return $request->validate([
            'sender_customer_id'   => 'required|exists:customers,id',
            'receiver_customer_id' => 'required|exists:customers,id|different:sender_customer_id',
            'agent_id'             => 'nullable|exists:agents,id',
            'description'          => 'nullable|string|max:500',
            'weight'               => 'required|numeric|min:0.01',
            'weight_unit'          => 'required|in:kg,lbs',
            'pieces'               => 'required|integer|min:1',
            'shipment_type'        => 'required|in:document,parcel,fragile,bulk',
            'origin_city'          => 'required|string|max:100',
            'destination_city'     => 'required|string|max:100',
            'origin_address'       => 'nullable|string|max:500',
            'destination_address'  => 'nullable|string|max:500',
            'charges'              => 'required|numeric|min:0',
            'cod_amount'           => 'nullable|numeric|min:0',
            'payment_type'         => 'required|in:prepaid,cod,credit',
            'expected_delivery'    => 'nullable|date|after_or_equal:today',
            'notes'                => 'nullable|string|max:1000',
        ]);
    }
}
