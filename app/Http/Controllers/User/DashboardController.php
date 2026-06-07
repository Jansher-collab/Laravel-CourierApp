<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get shipments where user is the sender or receiver customer
        $shipments = Shipment::with(['sender', 'receiver', 'latestStatus'])
            ->whereHas('sender', fn ($q) => $q->where('email', $user->email))
            ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email))
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('user.dashboard', compact('shipments'));
    }

    public function shipments(Request $request)
{
    $user = auth()->user();

    $query = Shipment::with(['sender', 'receiver'])
        ->where(function ($q) use ($user) {
            $q->whereHas('sender',   fn ($q) => $q->where('email', $user->email))
              ->orWhereHas('receiver', fn ($q) => $q->where('email', $user->email));
        })
        ->latest();

    if ($request->filled('search')) {
        $query->where('consignment_no', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $shipments = $query->paginate(15)->withQueryString();

    return view('user.shipments', compact('shipments'));
}
}