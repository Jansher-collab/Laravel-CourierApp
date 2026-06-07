<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\Shipment;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $driver;

    public function __construct()
    {
        $this->driver = config('sms.driver', 'log');
    }

    public function sendShipmentCreated(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver']);
        $url = url('/track?consignment_no=' . $shipment->consignment_no);

        $this->send(
            $shipment->sender->phone,
            "Dear {$shipment->sender->name}, your shipment has been booked. No: {$shipment->consignment_no}. Expected: " . optional($shipment->expected_delivery)->format('d M Y') . ". Track: {$url}",
            $shipment, 'shipment_created', $shipment->sender->name
        );

        $this->send(
            $shipment->receiver->phone,
            "Dear {$shipment->receiver->name}, a shipment from {$shipment->sender->name} is on the way. No: {$shipment->consignment_no}. Track: {$url}",
            $shipment, 'shipment_created', $shipment->receiver->name
        );
    }

    public function sendStatusUpdate(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver']);
        $status = ucfirst(str_replace('_', ' ', $shipment->status));
        $url    = url('/track?consignment_no=' . $shipment->consignment_no);
        $msg    = "Shipment {$shipment->consignment_no} is now: {$status}. Track: {$url}";

        $this->send($shipment->sender->phone,   $msg, $shipment, 'status_updated', $shipment->sender->name);
        $this->send($shipment->receiver->phone, $msg, $shipment, 'status_updated', $shipment->receiver->name);
    }

    public function sendDelivered(Shipment $shipment): void
    {
        $shipment->loadMissing(['sender', 'receiver']);

        $this->send(
            $shipment->sender->phone,
            "Dear {$shipment->sender->name}, shipment {$shipment->consignment_no} delivered to {$shipment->receiver->name}. Thank you!",
            $shipment, 'delivered', $shipment->sender->name
        );

        $this->send(
            $shipment->receiver->phone,
            "Dear {$shipment->receiver->name}, your shipment {$shipment->consignment_no} from {$shipment->sender->name} has been delivered. Thank you!",
            $shipment, 'delivered', $shipment->receiver->name
        );
    }

    public function sendCustom(string $phone, string $message, Shipment $shipment, string $recipientName = ''): void
    {
        $this->send($phone, $message, $shipment, 'manual', $recipientName);
    }

    protected function send(string $phone, string $message, Shipment $shipment, string $type, string $recipientName = ''): void
    {
        $phone  = $this->normalizePhone($phone);
        $status = 'sent';
        $error  = null;

        if (empty($phone)) {
            Log::warning("[SmsService] Empty phone for {$shipment->consignment_no}");
            return;
        }

        try {
            match ($this->driver) {
                'twilio' => $this->viaTwilio($phone, $message),
                default  => $this->viaLog($phone, $message),
            };
        } catch (\Throwable $e) {
            $status = 'failed';
            $error  = $e->getMessage();
            Log::error("[SmsService] Failed to {$phone}: {$error}");
        }

        // Log every SMS in email_logs table (channel = sms)
        EmailLog::create([
            'shipment_id'     => $shipment->id,
            'sent_by'         => auth()->id(),
            'recipient_email' => $phone,
            'recipient_name'  => $recipientName,
            'subject'         => "SMS:{$type}:{$shipment->consignment_no}",
            'message'         => $message,
            'status'          => $status,
            'error_message'   => $error,
        ]);
    }

    protected function viaTwilio(string $phone, string $message): void
    {
        $sid   = config('sms.twilio.sid');
        $token = config('sms.twilio.token');
        $from  = config('sms.twilio.from');

        if (!$sid || !$token || !$from) {
            throw new \RuntimeException('Twilio credentials missing. Set TWILIO_SID, TWILIO_TOKEN, TWILIO_FROM in .env');
        }

        $ch = curl_init("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query(['To' => $phone, 'From' => $from, 'Body' => $message]),
            CURLOPT_USERPWD        => "{$sid}:{$token}",
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        ]);
        $response = curl_exec($ch);
        $code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code >= 400) {
            $body = json_decode($response, true);
            throw new \RuntimeException($body['message'] ?? "Twilio HTTP {$code}");
        }
    }

    protected function viaLog(string $phone, string $message): void
    {
        // Dev stub — check storage/logs/laravel.log
        Log::info("[SMS STUB] To: {$phone} | {$message}");
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)]/', '', $phone);
        if (!str_starts_with($phone, '+')) {
            $phone = '+92' . ltrim($phone, '0');
        }
        return $phone;
    }
}
