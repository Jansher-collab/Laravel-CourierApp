<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\EmailLog;
use App\Models\Shipment;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    protected function getAgent(): Agent
    {
        return Agent::where('user_id', auth()->id())->firstOrFail();
    }

    public function index(Request $request)
    {
        $agent = $this->getAgent();

        $shipmentIds = Shipment::where('agent_id', $agent->id)->pluck('id');

        $query = EmailLog::with(['shipment'])
            ->whereIn('shipment_id', $shipmentIds);

        if ($request->filled('search')) {
            $query->where('subject', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            if ($request->type === 'email') {
                $query->where('subject', 'like', 'EMAIL:%');
            } else {
                $query->where('subject', 'like', 'SMS:%');
            }
        }

        $logs        = $query->latest()->paginate(20)->withQueryString();
        $sentCount   = EmailLog::whereIn('shipment_id', $shipmentIds)->where('status', 'sent')->count();
        $failedCount = EmailLog::whereIn('shipment_id', $shipmentIds)->where('status', 'failed')->count();

        return view('agent.emails.index', compact('logs', 'agent', 'sentCount', 'failedCount'));
    }
}