<?php

namespace App\Observers;

use App\Models\Registration;

class RegistrationObserver
{
    /**
     * Handle the Registration "created" event.
     */
    public function created(Registration $registration): void
    {
         // Send confirmation email
        $registration->user->notify(new \App\Notifications\RegistrationConfirmation($registration));
    }

    /**
     * Handle the Registration "updated" event.
     */
    public function updated(Registration $registration): void
    {
        if ($registration->isDirty('check_in_time') && !is_null($registration->check_in_time)) {
            // Send check-in confirmation
            $registration->user->notify(new \App\Notifications\CheckInConfirmation($registration));
        }
    }

    /**
     * Handle the Registration "deleted" event.
     */
    public function deleted(Registration $registration): void
    {
        //
    }

    /**
     * Handle the Registration "restored" event.
     */
    public function restored(Registration $registration): void
    {
        //
    }

    /**
     * Handle the Registration "force deleted" event.
     */
    public function forceDeleted(Registration $registration): void
    {
        //
    }
}
