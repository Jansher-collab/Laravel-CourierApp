<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Shipment;
use App\Services\SmsService;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function __construct(protected SmsService $sms) {}

    // ─── List all email/SMS logs ──────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = EmailLog::with(['shipment', 'sentBy'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('recipient_email', 'like', "%{$term}%")
                  ->orWhere('recipient_name', 'like', "%{$term}%")
                  ->orWhere('subject', 'like', "%{$term}%")
                  ->orWhereHas('shipment', fn ($s) => $s->where('consignment_no', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(20)->withQueryString();

        $stats = [
            'total'  => EmailLog::count(),
            'sent'   => EmailLog::where('status', 'sent')->count(),
            'failed' => EmailLog::where('status', 'failed')->count(),
        ];

        return view('admin.emails.index', compact('logs', 'stats'));
    }

    // ─── Send manual SMS to sender/receiver of a shipment ────────────────────

    public function send(Request $request)
    {
        $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'recipient'   => 'required|in:sender,receiver,both',
            'message'     => 'required|string|max:500',
        ]);

        $shipment = Shipment::with(['sender', 'receiver'])->findOrFail($request->shipment_id);

        if (in_array($request->recipient, ['sender', 'both'])) {
            $this->sms->sendCustom(
                $shipment->sender->phone,
                $request->message,
                $shipment,
                $shipment->sender->name
            );
        }

        if (in_array($request->recipient, ['receiver', 'both'])) {
            $this->sms->sendCustom(
                $shipment->receiver->phone,
                $request->message,
                $shipment,
                $shipment->receiver->name
            );
        }

        return back()->with('success', 'SMS sent successfully.');
    }
}
