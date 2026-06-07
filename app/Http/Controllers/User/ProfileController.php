<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalShipments = Shipment::where(function ($q) use ($user) {
            $q->whereHas('sender',   fn ($q) => $q->where('email', $user->email))
              ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email));
        })->count();

        $deliveredShipments = Shipment::where('status', 'delivered')
            ->where(function ($q) use ($user) {
                $q->whereHas('sender',   fn ($q) => $q->where('email', $user->email))
                  ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email));
            })->count();

        $inTransitShipments = Shipment::whereIn('status', ['in_transit', 'out_for_delivery', 'picked_up'])
            ->where(function ($q) use ($user) {
                $q->whereHas('sender',   fn ($q) => $q->where('email', $user->email))
                  ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email));
            })->count();

        $pendingShipments = Shipment::where('status', 'pending')
            ->where(function ($q) use ($user) {
                $q->whereHas('sender',   fn ($q) => $q->where('email', $user->email))
                  ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email));
            })->count();

        return view('user.profile', compact(
            'totalShipments',
            'deliveredShipments',
            'inTransitShipments',
            'pendingShipments'
        ));
    }
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|max:20',
            'city'    => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);
        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'city'    => $request->city,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}