<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class PublicTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'consignment_no' => 'required'
        ]);

        $shipment = Shipment::with('statuses')
            ->where('consignment_no', $request->consignment_no)
            ->first();

        if (!$shipment) {
            return back()->with('error', 'Shipment not found');
        }

        return view('tracking.result', compact('shipment'));
    }
}