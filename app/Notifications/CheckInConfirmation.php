<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CheckInConfirmation extends Notification implements ShouldQueue
{
    use Queueable;

    protected $registration;

    public function __construct(Registration $registration)
    {
        $this->registration = $registration;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Event Check-in Confirmed')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You have successfully checked in for: ' . $this->registration->event->name)
            ->line('Check-in time: ' . $this->registration->check_in_time->format('F j, Y - g:i A'))
            ->line('Venue: ' . $this->registration->event->venue->name)
            ->action('View Registration Details', route('registrations.show', $this->registration))
            ->line('Enjoy the event!');
    }

    public function toArray($notifiable)
    {
        return [
            'registration_id' => $this->registration->id,
            'event_name' => $this->registration->event->name,
            'check_in_time' => $this->registration->check_in_time,
        ];
    }
}