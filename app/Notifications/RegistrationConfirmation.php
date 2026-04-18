<?php

namespace App\Notifications;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationConfirmation extends Notification implements ShouldQueue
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
            ->subject('Event Registration Confirmed')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You have successfully registered for: ' . $this->registration->event->name)
            ->line('Date: ' . $this->registration->event->start_date->format('F j, Y - g:i A'))
            ->line('Venue: ' . $this->registration->event->venue->name)
            ->line('Address: ' . $this->registration->event->venue->address)
            ->action('View Event Details', route('events.show', $this->registration->event))
            ->line('Thank you for registering!');
    }

    public function toArray($notifiable)
    {
        return [
            'registration_id' => $this->registration->id,
            'event_name' => $this->registration->event->name,
        ];
    }
}