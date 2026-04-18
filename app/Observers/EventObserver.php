<?php

namespace App\Observers;

use App\Models\Event;

class EventObserver
{
    /**
     * Handle the Event "creating" event.
     */
    public function creating(Event $event): void
    {
        if (empty($event->qr_code)) {
            $event->qr_code = 'event_' . uniqid();
        }
    }

    /**
     * Handle the Event "updating" event.
     */
    public function updating(Event $event): void
    {
        if ($event->isDirty('status') && $event->status === 'cancelled') {
            // Notify all registered users about cancellation
            foreach ($event->registrations as $registration) {
                $registration->user->notify(new \App\Notifications\EventCancelled($event));
            }
        }
    }

    /**
     * Handle the Event "deleted" event.
     */
    public function deleted(Event $event): void
    {
        //
    }

    /**
     * Handle the Event "restored" event.
     */
    public function restored(Event $event): void
    {
        //
    }

    /**
     * Handle the Event "force deleted" event.
     */
    public function forceDeleted(Event $event): void
    {
        //
    }
}
