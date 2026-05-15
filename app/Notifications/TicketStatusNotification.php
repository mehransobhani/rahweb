<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $ticketTitle,
        public string $newStatus,
    )
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'تغییر وضعیت تیکت',
            'message' => "وضعیت تیکت '{$this->ticketTitle}' به حالت '{$this->newStatus}' تغییر کرد.",
            'status' => $this->newStatus,
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
