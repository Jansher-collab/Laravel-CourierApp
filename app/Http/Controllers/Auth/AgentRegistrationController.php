<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgentRegistrationController extends Controller
{
    // ─── Show registration form ───────────────────────────────────────────

    public function showForm()
    {
        return view('auth.agent-register');
    }

    // ─── Handle registration ──────────────────────────────────────────────

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'required|string|max:20',
            'password'    => 'required|string|min:8|confirmed',
            'branch_name' => 'required|string|max:100',
            'city'        => 'required|string|max:100',
            'region'      => 'nullable|string|max:100',
            'address'     => 'nullable|string|max:500',
        ]);

        // Create user account with agent role (inactive until approved)
        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'password'  => Hash::make($data['password']),
            'role'      => 'agent',
            'is_active' => false, // disabled until admin approves
        ]);

        // Create agent profile with pending status
        Agent::create([
            'user_id'     => $user->id,
            'agent_code'  => 'AGT-' . strtoupper(Str::random(6)),
            'branch_name' => $data['branch_name'],
            'city'        => $data['city'],
            'region'      => $data['region'] ?? null,
            'phone'       => $data['phone'],
            'address'     => $data['address'] ?? null,
            'is_active'   => false,
            'status'      => 'pending',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration submitted! Your account is pending admin approval. You will be notified once approved.');
    }
}