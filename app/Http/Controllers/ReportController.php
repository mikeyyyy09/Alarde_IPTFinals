<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Venue;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')->get();
        $venues = Venue::withCount('events')->get();
        $totalRegistrations = Registration::count();
        $checkedInCount = Registration::whereNotNull('check_in_time')->count();
        
        return view('reports.index', compact(
            'events',
            'venues',
            'totalRegistrations',
            'checkedInCount'
        ));
    }

    public function downloadPdf()
    {
        $events = Event::with(['venue', 'registrations'])
            ->withCount('registrations')
            ->get();
        
        $pdf = PDF::loadView('reports.pdf', compact('events'));
        
        return $pdf->download('events-report.pdf');
    }

    public function eventReport(Event $event)
    {
        $event->load(['venue', 'registrations.user', 'registrations.attendees']);
        
        return view('reports.event', compact('event'));
    }

    public function eventReportPdf(Event $event)
    {
        $event->load(['venue', 'registrations.user', 'registrations.attendees']);
        
        $pdf = PDF::loadView('reports.event-pdf', compact('event'));
        
        return $pdf->download("event-{$event->id}-report.pdf");
    }
}
