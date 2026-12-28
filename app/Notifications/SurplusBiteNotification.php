<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SurplusBiteNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $actionUrl = '/dashboard',
        public string $icon = 'bi-bell-fill',
        public string $color = 'success',
        public string $category = 'system'
    ) {}

    /**
     * Deliver via database channel so notifications work immediately without a queue worker.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Structured JSON payload saved in `notifications.data`.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'action_url' => $this->actionUrl,
            'icon' => $this->icon,
            'color' => $this->color,
            'category' => $this->category,
        ];
    }

    /**
     * Helper to dispatch safely without breaking database transactions if notification fails.
     */
    public static function sendSafe(?object $notifiable, self $notification): void
    {
        if (!$notifiable || !method_exists($notifiable, 'notify')) {
            return;
        }

        try {
            $notifiable->notify($notification);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
