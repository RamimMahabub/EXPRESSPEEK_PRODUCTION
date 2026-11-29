<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Shipment;

class ShipmentStatusUpdatedNotification extends Notification
{
    use Queueable;

    public $shipment;

    public function __construct(Shipment $shipment)
    {
        $this->shipment = $shipment;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Shipment Update',
            'message' => 'Your shipment (' . $this->shipment->tracking_number . ') status has been updated to: ' . $this->shipment->status_label,
            'action_url' => route('tracking.index') . '?tracking_number=' . $this->shipment->tracking_number,
            'icon' => 'truck',
            'color' => 'violet'
        ];
    }
}
