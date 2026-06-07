<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\Shipment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Message;

class EmailService
{
    public function sendShipmentCreated(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver', 'agent']);
        $url = url('/track?consignment_no=' . $shipment->consignment_no);

        // Email to sender
        if ($shipment->sender?->email) {
            $subject = "Shipment Booked — {$shipment->consignment_no}";
            $message = $this->buildBookingEmail($shipment, $shipment->sender->name, $url);
            $this->send($shipment->sender->email, $shipment->sender->name, $subject, $message, $shipment, 'shipment_created');
        }

        // Email to receiver
        if ($shipment->receiver?->email) {
            $subject = "Shipment Coming Your Way — {$shipment->consignment_no}";
            $message = $this->buildReceiverBookingEmail($shipment, $shipment->receiver->name, $url);
            $this->send($shipment->receiver->email, $shipment->receiver->name, $subject, $message, $shipment, 'shipment_created');
        }
    }

    public function sendStatusUpdate(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver']);
        $url    = url('/track?consignment_no=' . $shipment->consignment_no);
        $status = ucwords(str_replace('_', ' ', $shipment->status));

        $message = $this->buildStatusEmail($shipment, $status, $url);
        $subject = "Shipment Update: {$status} — {$shipment->consignment_no}";

        if ($shipment->sender?->email) {
            $this->send($shipment->sender->email, $shipment->sender->name, $subject, $message, $shipment, 'status_updated');
        }
        if ($shipment->receiver?->email) {
            $this->send($shipment->receiver->email, $shipment->receiver->name, $subject, $message, $shipment, 'status_updated');
        }
    }

    public function sendDelivered(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver']);
        $url = url('/track?consignment_no=' . $shipment->consignment_no);

        if ($shipment->sender?->email) {
            $subject = "Shipment Delivered — {$shipment->consignment_no}";
            $message = $this->buildDeliveredEmail($shipment, $shipment->sender->name, true, $url);
            $this->send($shipment->sender->email, $shipment->sender->name, $subject, $message, $shipment, 'delivered');
        }

        if ($shipment->receiver?->email) {
            $subject = "Your Shipment Has Arrived — {$shipment->consignment_no}";
            $message = $this->buildDeliveredEmail($shipment, $shipment->receiver->name, false, $url);
            $this->send($shipment->receiver->email, $shipment->receiver->name, $subject, $message, $shipment, 'delivered');
        }
    }

   protected function send(string $email, string $name, string $subject, string $htmlBody, Shipment $shipment, string $type): void
{
    $status = 'sent';
    $error  = null;

    try {
        Mail::html($htmlBody, function (Message $msg) use ($email, $name, $subject) {
            $msg->to($email, $name)
                ->subject($subject);
        });
    } catch (\Throwable $e) {
        $status = 'failed';
        $error  = $e->getMessage();
        Log::error("[EmailService] Failed to {$email}: {$error}");
    }

    EmailLog::create([
        'shipment_id'     => $shipment->id,
        'sent_by'         => auth()->id(),
        'recipient_email' => $email,
        'recipient_name'  => $name,
        'subject'         => "EMAIL:{$type}:{$shipment->consignment_no}",
        'message'         => $subject,
        'status'          => $status,
        'error_message'   => $error,
    ]);
}

    protected function buildBookingEmail(Shipment $shipment, string $name, string $url): string
    {
        $expected = optional($shipment->expected_delivery)->format('d M Y') ?? 'N/A';
        return $this->wrap("
            <h2 style='margin:0 0 8px;font-size:20px;color:#111;'>Shipment Booked ✅</h2>
            <p style='margin:0 0 20px;color:#555;'>Dear <strong>{$name}</strong>, your shipment has been booked successfully.</p>
            {$this->shipmentTable($shipment, $expected)}
            <p style='margin:20px 0 0;'>
                <a href='{$url}' style='background:#111;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-size:14px;'>Track Shipment</a>
            </p>
        ");
    }

    protected function buildReceiverBookingEmail(Shipment $shipment, string $name, string $url): string
    {
        $expected = optional($shipment->expected_delivery)->format('d M Y') ?? 'N/A';
        return $this->wrap("
            <h2 style='margin:0 0 8px;font-size:20px;color:#111;'>Shipment On Its Way 📦</h2>
            <p style='margin:0 0 20px;color:#555;'>Dear <strong>{$name}</strong>, a shipment from <strong>{$shipment->sender->name}</strong> is on its way to you.</p>
            {$this->shipmentTable($shipment, $expected)}
            <p style='margin:20px 0 0;'>
                <a href='{$url}' style='background:#111;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-size:14px;'>Track Shipment</a>
            </p>
        ");
    }

    protected function buildStatusEmail(Shipment $shipment, string $status, string $url): string
    {
        return $this->wrap("
            <h2 style='margin:0 0 8px;font-size:20px;color:#111;'>Shipment Status Updated 🔄</h2>
            <p style='margin:0 0 20px;color:#555;'>Your shipment <strong>{$shipment->consignment_no}</strong> status is now: <strong>{$status}</strong>.</p>
            <p style='margin:20px 0 0;'>
                <a href='{$url}' style='background:#111;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-size:14px;'>Track Shipment</a>
            </p>
        ");
    }

    protected function buildDeliveredEmail(Shipment $shipment, string $name, bool $isSender, string $url): string
    {
        $msg = $isSender
            ? "Your shipment <strong>{$shipment->consignment_no}</strong> has been delivered to <strong>{$shipment->receiver->name}</strong>."
            : "Your shipment <strong>{$shipment->consignment_no}</strong> from <strong>{$shipment->sender->name}</strong> has been delivered successfully.";

        return $this->wrap("
            <h2 style='margin:0 0 8px;font-size:20px;color:#111;'>Shipment Delivered 🎉</h2>
            <p style='margin:0 0 20px;color:#555;'>Dear <strong>{$name}</strong>, {$msg}</p>
            <p style='margin:20px 0 0;'>
                <a href='{$url}' style='background:#111;color:#fff;padding:10px 22px;border-radius:6px;text-decoration:none;font-size:14px;'>View Details</a>
            </p>
        ");
    }

    protected function shipmentTable(Shipment $shipment, string $expected): string
    {
        return "
        <table style='width:100%;border-collapse:collapse;font-size:14px;'>
            <tr style='background:#f7f6f2;'><td style='padding:8px 12px;color:#888;width:40%;'>Consignment</td><td style='padding:8px 12px;font-weight:600;'>{$shipment->consignment_no}</td></tr>
            <tr><td style='padding:8px 12px;color:#888;'>From</td><td style='padding:8px 12px;'>{$shipment->origin_city}</td></tr>
            <tr style='background:#f7f6f2;'><td style='padding:8px 12px;color:#888;'>To</td><td style='padding:8px 12px;'>{$shipment->destination_city}</td></tr>
            <tr><td style='padding:8px 12px;color:#888;'>Type</td><td style='padding:8px 12px;'>".ucfirst($shipment->shipment_type)."</td></tr>
            <tr style='background:#f7f6f2;'><td style='padding:8px 12px;color:#888;'>Expected Delivery</td><td style='padding:8px 12px;'>{$expected}</td></tr>
        </table>";
    }

    protected function wrap(string $content): string
    {
        return "
        <!DOCTYPE html>
        <html><body style='margin:0;padding:0;background:#f0efe9;font-family:system-ui,sans-serif;'>
        <div style='max-width:560px;margin:40px auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e6e5df;'>
            <div style='background:#111;padding:20px 28px;'>
                <h1 style='margin:0;color:#fff;font-size:16px;font-weight:600;letter-spacing:-0.02em;'>Courier Management System</h1>
            </div>
            <div style='padding:28px;'>{$content}</div>
            <div style='padding:16px 28px;border-top:1px solid #e6e5df;background:#f7f6f2;font-size:12px;color:#aaa;'>
                This is an automated message. Please do not reply to this email.
            </div>
        </div>
        </body></html>";
    }
}