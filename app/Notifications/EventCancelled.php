<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    protected $event;

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Event Cancelled')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('We regret to inform you that the event "' . $this->event->name . '" has been cancelled.')
            ->line('The event was scheduled for: ' . $this->event->start_date->format('F j, Y - g:i A'))
            ->line('If you have already paid, you will receive a full refund.')
            ->action('View Other Events', route('events.index'))
            ->line('We apologize for any inconvenience.');
    }

    public function toArray($notifiable)
    {
        return [
            'event_id' => $this->event->id,
            'event_name' => $this->event->name,
        ];
    }
}