<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Customer;
use App\Models\Shipment;
use App\Services\ShipmentWorkflowService;
use App\Services\EmailService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentWorkflowService $workflow,
        protected EmailService            $email
    ) {}

    protected function getAgent(): Agent
    {
        $agent = Agent::where('user_id', auth()->id())->first();
        if (!$agent) abort(403, 'No agent profile found for your account.');
        return $agent;
    }

    protected function scopedQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $agent = $this->getAgent();
        return Shipment::where('agent_id', $agent->id);
    }

    public function index(Request $request)
    {
        $agent = $this->getAgent();
        $query = Shipment::with(['sender', 'receiver', 'latestStatus'])
                    ->where('agent_id', $agent->id);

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

        $shipments = $query->latest()->paginate(15)->withQueryString();

        return view('agent.shipments.index', compact('shipments', 'agent'));
    }

    public function show(Shipment $shipment)
    {
        $agent = $this->getAgent();
        abort_if($shipment->agent_id !== $agent->id, 403);

        $shipment->load(['sender', 'receiver', 'createdBy', 'statuses.updatedBy', 'emailLogs']);

        // Only allow agent-specific statuses
        $allowedStatuses = collect($this->workflow->allowedNext($shipment->status))
            ->filter(fn($s) => in_array($s, ['in_transit', 'out_for_delivery', 'delivered', 'returned']))
            ->values()
            ->toArray();

        return view('agent.shipments.show', compact('shipment', 'allowedStatuses'));
    }

    public function edit(Shipment $shipment)
    {
        $agent = $this->getAgent();
        abort_if($shipment->agent_id !== $agent->id, 403);

        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        return view('agent.shipments.edit', compact('shipment', 'customers'));
    }

    public function update(Request $request, Shipment $shipment)
{
    $agent = $this->getAgent();
    abort_if($shipment->agent_id !== $agent->id, 403);

    $data = $request->validate([
        'weight'      => 'required|numeric|min:0.1',
        'weight_unit' => 'required|in:kg,lbs,g',
        'notes'       => 'nullable|string|max:1000',
    ]);

    $shipment->update($data);

    return redirect()->route('agent.shipments.show', $shipment)
        ->with('success', 'Shipment updated successfully.');
}
    public function updateStatus(Request $request, Shipment $shipment)
    {
        $agent = $this->getAgent();
        abort_if($shipment->agent_id !== $agent->id, 403);

        $request->validate([
            'status'   => 'required|in:in_transit,out_for_delivery,delivered,returned',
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

    public function print(Shipment $shipment)
    {
        $agent = $this->getAgent();
        abort_if($shipment->agent_id !== $agent->id, 403);

        $shipment->load(['sender', 'receiver', 'createdBy', 'statuses.updatedBy']);
        $agentRecord = $agent;

        return view('agent.shipments.print', compact('shipment', 'agentRecord'));
    }

    public function downloadReport(Request $request)
    {
        $agent = $this->getAgent();

        $query = Shipment::with(['sender', 'receiver'])
            ->where('agent_id', $agent->id);

        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status'))    $query->where('status', $request->status);

        $shipments = $query->latest()->get();
        $filename  = 'branch_report_' . $agent->city . '_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($shipments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Consignment No', 'Sender', 'Sender Phone',
                'Receiver', 'Receiver Phone',
                'Origin', 'Destination',
                'Weight', 'Pieces', 'Type',
                'Charges', 'COD Amount', 'Payment',
                'Status', 'Expected Delivery', 'Delivered At', 'Booked At',
            ]);

            foreach ($shipments as $s) {
                fputcsv($handle, [
                    $s->consignment_no,
                    $s->sender->name,  $s->sender->phone,
                    $s->receiver->name, $s->receiver->phone,
                    $s->origin_city,   $s->destination_city,
                    $s->weight . ' ' . $s->weight_unit,
                    $s->pieces,        $s->shipment_type,
                    $s->charges,       $s->cod_amount,
                    $s->payment_type,  $s->status,
                    optional($s->expected_delivery)->format('d M Y'),
                    optional($s->delivered_at)->format('d M Y H:i'),
                    $s->created_at->format('d M Y H:i'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}