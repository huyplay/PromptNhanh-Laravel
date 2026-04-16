<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPaidNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('PromptNhanh - Thanh toan thanh cong')
            ->greeting('Xin chao ' . $notifiable->name . '!')
            ->line('Don hang ' . $this->order->order_code . ' da duoc xac nhan thanh toan.')
            ->line('Goi ' . $this->order->plan->name . ' cua ban da duoc kich hoat.')
            ->action('Xem lich su goi', route('dashboard.subscription'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'order_paid',
            'order_code' => $this->order->order_code,
            'amount' => (float) $this->order->amount,
            'message' => 'Don hang ' . $this->order->order_code . ' da duoc xac nhan thanh toan.',
            'action_url' => route('orders.show', $this->order->order_code),
        ];
    }
}
