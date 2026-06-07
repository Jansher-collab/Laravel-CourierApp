<?php

namespace App\Notifications;

use App\Models\Shipment;
use App\Models\ShipmentStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShipmentStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Shipment       $shipment,
        protected ShipmentStatus $statusRecord
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("Shipment #{$this->shipment->consignment_no} — Status Updated")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your shipment status has been updated. Here are the latest details:")
            ->line("---")
            ->line("**Consignment #:** {$this->shipment->consignment_no}")
            ->line("**From:** {$this->shipment->origin_city}")
            ->line("**To:** {$this->shipment->destination_city}")
            ->line("**New Status:** {$this->statusRecord->status}")
            ->line("**Updated At:** " . $this->statusRecord->status_time->format('d M Y, h:i A'));

        if ($this->statusRecord->location) {
            $mail->line("**Current Location:** {$this->statusRecord->location}");
        }

        if ($this->statusRecord->remarks) {
            $mail->line("**Remarks:** {$this->statusRecord->remarks}");
        }

        if ($this->statusRecord->status === 'delivered') {
            $mail->line("---")
                 ->line("Your shipment has been delivered successfully. Thank you for using our service!");
        }

        if ($this->statusRecord->status === 'returned') {
            $mail->line("---")
                 ->line("Your shipment could not be delivered and has been returned. Please contact us for further assistance.");
        }

        return $mail->line("---")
                    ->line("For any queries please contact our support team.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'shipment_id'    => $this->shipment->id,
            'consignment_no' => $this->shipment->consignment_no,
            'status'         => $this->statusRecord->status,
            'event'          => 'status_updated',
        ];
    }
}