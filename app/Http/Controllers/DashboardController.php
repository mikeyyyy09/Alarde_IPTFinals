<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalEvents = Event::count();
        $totalVenues = Venue::count();
        $myRegistrations = Registration::where('user_id', $user->id)->count();
        $upcomingEvents = Event::where('start_date', '>=', now())
            ->where('status', 'upcoming')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalEvents',
            'totalVenues',
            'myRegistrations',
            'upcomingEvents'
        ));
    }
}
