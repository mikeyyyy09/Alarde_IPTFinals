<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalEvents = Event::count();
        $totalVenues = Venue::count();
        $totalRegistrations = Registration::count();
        $recentRegistrations = Registration::with(['event', 'user'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalEvents',
            'totalVenues',
            'totalRegistrations',
            'recentRegistrations'
        ));
    }
}
