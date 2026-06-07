<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShipmentDelayed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Shipment $shipment,
        protected int      $delayedByDays
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("[DELAY ALERT] Shipment #{$this->shipment->consignment_no} is Overdue")
            ->greeting("Hello {$notifiable->name},")
            ->line("The following shipment has exceeded its expected delivery date and requires immediate attention.")
            ->line("---")
            ->line("**Consignment #:** {$this->shipment->consignment_no}")
            ->line("**From:** {$this->shipment->origin_city}")
            ->line("**To:** {$this->shipment->destination_city}")
            ->line("**Weight:** {$this->shipment->weight} {$this->shipment->weight_unit}")
            ->line("**Expected Delivery:** " . optional($this->shipment->expected_delivery)->format('d M Y'))
            ->line("**Delayed By:** {$this->delayedByDays} day(s)")
            ->line("**Current Status:** " . ($this->shipment->latestStatus?->status ?? 'Unknown'))
            ->line("**Assigned Agent:** " . ($this->shipment->agent?->name ?? 'Unassigned'))
            ->line("**Sender:** " . ($this->shipment->sender?->name ?? 'N/A'))
            ->line("**Receiver:** " . ($this->shipment->receiver?->name ?? 'N/A'))
            ->line("---")
            ->line("Please take immediate action to resolve this delay and update the shipment status accordingly.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'shipment_id'    => $this->shipment->id,
            'consignment_no' => $this->shipment->consignment_no,
            'delayed_by_days'=> $this->delayedByDays,
            'event'          => 'shipment_delayed',
        ];
    }
}