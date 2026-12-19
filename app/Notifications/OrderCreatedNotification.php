<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New order received',
            'message' => "{$this->order->customer_name} placed order {$this->order->order_number}.",
            'order_number' => $this->order->order_number,
            'url' => route('admin.orders.show', $this->order),
        ];
    }
}
