<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentApprovalController extends Controller
{
    // ─── List pending agents ──────────────────────────────────────────────

    public function index(Request $request)
    {
        $filter = $request->get('filter', 'pending');

        $agents = Agent::with('user')
            ->when($filter !== 'all', fn($q) => $q->where('status', $filter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending'  => Agent::where('status', 'pending')->count(),
            'approved' => Agent::where('status', 'approved')->count(),
            'rejected' => Agent::where('status', 'rejected')->count(),
            'all'      => Agent::count(),
        ];

        return view('admin.agents.approvals', compact('agents', 'counts', 'filter'));
    }

    // ─── Approve agent ────────────────────────────────────────────────────

    public function approve(Agent $agent)
    {
        $agent->update([
            'status'    => 'approved',
            'is_active' => true,
        ]);

        // Activate the user account
        $agent->user?->update(['is_active' => true]);

        return back()->with('success', "Agent \"{$agent->branch_name}\" has been approved and activated.");
    }

    // ─── Reject agent ─────────────────────────────────────────────────────

    public function reject(Request $request, Agent $agent)
    {
        $agent->update([
            'status'    => 'rejected',
            'is_active' => false,
        ]);

        // Keep user account inactive
        $agent->user?->update(['is_active' => false]);

        return back()->with('success', "Agent \"{$agent->branch_name}\" has been rejected.");
    }
}