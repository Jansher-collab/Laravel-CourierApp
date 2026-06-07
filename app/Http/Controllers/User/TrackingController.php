<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    // ─── Track form ───────────────────────────────────────────────────────────

    public function index()
    {
        return view('user.track.index');
    }

    // ─── Search by consignment number ─────────────────────────────────────────

    public function track(Request $request)
    {
        $request->validate([
            'consignment_no' => 'required|string|max:30',
        ]);

        $shipment = Shipment::with([
            'sender',
            'receiver',
            'agent',
            'statuses.updatedBy',
            'latestStatus',
        ])->where('consignment_no', strtoupper(trim($request->consignment_no)))->first();

        if (!$shipment) {
            return back()
                ->withInput()
                ->with('error', 'No shipment found with consignment number "' . $request->consignment_no . '".');
        }

        // Verify this shipment belongs to the logged-in user
        $user = auth()->user();
        $ownedByUser = $shipment->sender->email === $user->email
                    || $shipment->receiver->email === $user->email
                    || $shipment->sender->phone  === $user->phone
                    || $shipment->receiver->phone === $user->phone;

        if (!$ownedByUser) {
            return back()
                ->withInput()
                ->with('error', 'This shipment is not associated with your account.');
        }

        return view('user.track.result', compact('shipment'));
    }

    // ─── Print tracking details ───────────────────────────────────────────────

    public function print(Shipment $shipment)
    {
        $user = auth()->user();

        $shipment->load(['sender', 'receiver', 'agent', 'statuses.updatedBy']);

        $ownedByUser = $shipment->sender->email === $user->email
                    || $shipment->receiver->email === $user->email
                    || $shipment->sender->phone  === $user->phone
                    || $shipment->receiver->phone === $user->phone;

        abort_if(!$ownedByUser, 403);

        return view('user.track.print', compact('shipment'));
    }
}
