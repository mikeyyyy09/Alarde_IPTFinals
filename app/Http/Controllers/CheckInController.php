<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function checkIn(Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && $registration->user_id !== auth()->id()) {
            abort(403);
        }

        if ($registration->isCheckedIn()) {
            return back()->with('error', 'Already checked in.');
        }

        $registration->update([
            'check_in_time' => now(),
            'status' => 'checked_in'
        ]);

        return back()->with('success', 'Check-in successful.');
    }

    public function checkOut(Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && $registration->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$registration->isCheckedIn()) {
            return back()->with('error', 'Not checked in yet.');
        }

        $registration->update([
            'check_out_time' => now(),
            'status' => 'checked_out'
        ]);

        return back()->with('success', 'Check-out successful.');
    }

}
