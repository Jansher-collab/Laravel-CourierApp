<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgentController extends Controller
{
    // ─── List ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
{
    $query = Agent::with('user')->latest();

    if ($request->filled('search')) {
        $term = $request->search;
        $query->where(function ($q) use ($term) {
            $q->where('branch_name', 'like', "%{$term}%")
              ->orWhere('city', 'like', "%{$term}%")
              ->orWhere('agent_code', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    if ($request->filled('status')) {
        $query->where('is_active', $request->status === 'active');
    }

    // No status filter here — show all agents regardless of approval status
    $agents = $query->paginate(15)->withQueryString();
    $cities = Agent::distinct()->orderBy('city')->pluck('city');

    $counts = [
        'pending'  => Agent::where('status', 'pending')->count(),
        'approved' => Agent::where('status', 'approved')->count(),
        'rejected' => Agent::where('status', 'rejected')->count(),
    ];

    return view('admin.agents.index', compact('agents', 'cities', 'counts'));
}

    // ─── Create ───────────────────────────────────────────────────────────────

    public function create()
    {
        return view('admin.agents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'required|string|max:20',
            'city'        => 'required|string|max:100',
            'branch_name' => 'required|string|max:150',
            'region'      => 'nullable|string|max:100',
            'address'     => 'nullable|string|max:500',
            'password'    => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => 'agent',
                'phone'     => $request->phone,
                'city'      => $request->city,
                'is_active' => true,
            ]);

            do {
                $code = 'AGT-' . strtoupper(Str::random(6));
            } while (Agent::where('agent_code', $code)->exists());

            Agent::create([
                'user_id'     => $user->id,
                'agent_code'  => $code,
                'branch_name' => $request->branch_name,
                'city'        => $request->city,
                'region'      => $request->region,
                'phone'       => $request->phone,
                'address'     => $request->address,
                'is_active'   => true,
                'status'      => 'approved', // admin-created agents are auto-approved
            ]);
        });

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent created successfully with login credentials.');
    }

    // ─── Approve ──────────────────────────────────────────────────────────────

    public function approve(Agent $agent)
    {
        $agent->update(['status' => 'approved', 'is_active' => true]);
        $agent->user->update(['is_active' => true]);

        return back()->with('success', "Agent {$agent->user->name} has been approved and activated.");
    }

    // ─── Reject ───────────────────────────────────────────────────────────────

    public function reject(Agent $agent)
    {
        $agent->update(['status' => 'rejected', 'is_active' => false]);
        $agent->user->update(['is_active' => false]);

        return back()->with('success', "Agent {$agent->user->name} has been rejected.");
    }

    // ─── Show ─────────────────────────────────────────────────────────────────

    public function show(Agent $agent)
    {
        $agent->load('user');

        $stats = [
            'total'      => $agent->shipments()->count(),
            'delivered'  => $agent->shipments()->where('status', 'delivered')->count(),
            'in_transit' => $agent->shipments()->where('status', 'in_transit')->count(),
            'pending'    => $agent->shipments()->whereIn('status', ['booked', 'out_for_delivery'])->count(),
            'returned'   => $agent->shipments()->where('status', 'returned')->count(),
            'cancelled'  => $agent->shipments()->where('status', 'cancelled')->count(),
        ];

        $recentShipments = $agent->shipments()
            ->with(['sender', 'receiver', 'latestStatus'])
            ->latest()->take(10)->get();

        return view('admin.agents.show', compact('agent', 'stats', 'recentShipments'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────

    public function edit(Agent $agent)
    {
        $agent->load('user');
        return view('admin.agents.edit', compact('agent'));
    }

    public function update(Request $request, Agent $agent)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $agent->user_id,
            'phone'       => 'required|string|max:20',
            'city'        => 'required|string|max:100',
            'branch_name' => 'required|string|max:150',
            'region'      => 'nullable|string|max:100',
            'address'     => 'nullable|string|max:500',
            'password'    => 'nullable|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request, $agent) {
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'city'  => $request->city,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $agent->user->update($userData);

            $agent->update([
                'branch_name' => $request->branch_name,
                'city'        => $request->city,
                'region'      => $request->region,
                'phone'       => $request->phone,
                'address'     => $request->address,
            ]);
        });

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent updated successfully.');
    }

    // ─── Toggle active / inactive ─────────────────────────────────────────────

    public function toggleStatus(Agent $agent)
    {
        $newStatus = !$agent->is_active;
        $agent->update(['is_active' => $newStatus]);
        $agent->user->update(['is_active' => $newStatus]);

        return back()->with('success', 'Agent ' . ($newStatus ? 'activated' : 'deactivated') . ' successfully.');
    }

    // ─── Delete ───────────────────────────────────────────────────────────────

    public function destroy(Agent $agent)
    {
        $active = $agent->shipments()
            ->whereNotIn('status', ['delivered', 'cancelled', 'returned'])
            ->count();

        if ($active > 0) {
            return back()->with('error', "Cannot delete: agent has {$active} active shipment(s). Reassign or cancel them first.");
        }

        DB::transaction(function () use ($agent) {
            $user = $agent->user;
            $agent->delete();
            $user?->delete();
        });

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent deleted successfully.');
    }
}