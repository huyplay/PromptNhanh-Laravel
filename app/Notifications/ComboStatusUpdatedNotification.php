<?php

namespace App\Notifications;

use App\Models\Combo;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ComboStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Combo $combo, private readonly string $status) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = $this->status === 'approved'
            ? 'Combo "' . $this->combo->title . '" da duoc duyet.'
            : 'Combo "' . $this->combo->title . '" da bi tu choi.';

        return [
            'type' => 'combo_status_updated',
            'combo_id' => $this->combo->id,
            'combo_slug' => $this->combo->slug,
            'status' => $this->status,
            'message' => $message,
            'action_url' => route('dashboard.my-prompts'),
        ];
    }
}
