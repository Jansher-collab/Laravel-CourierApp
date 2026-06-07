<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShipmentCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Shipment $shipment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Shipment #{$this->shipment->consignment_no} Booked Successfully")
            ->greeting("Hello {$notifiable->name},")
            ->line("A new shipment has been booked in our system.")
            ->line("---")
            ->line("**Consignment #:** {$this->shipment->consignment_no}")
            ->line("**From:** {$this->shipment->origin_city}")
            ->line("**To:** {$this->shipment->destination_city}")
            ->line("**Weight:** {$this->shipment->weight} {$this->shipment->weight_unit}")
            ->line("**Pieces:** {$this->shipment->pieces}")
            ->line("**Shipment Type:** {$this->shipment->shipment_type}")
            ->line("**Charges:** Rs. {$this->shipment->charges}")
            ->line("**Payment Type:** {$this->shipment->payment_type}")
            ->line("**Expected Delivery:** " . optional($this->shipment->expected_delivery)->format('d M Y'))
            ->line("**Status:** {$this->shipment->status}")
            ->line("---")
            ->line("Thank you for choosing our courier service.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'shipment_id'    => $this->shipment->id,
            'consignment_no' => $this->shipment->consignment_no,
            'event'          => 'shipment_created',
        ];
    }
}