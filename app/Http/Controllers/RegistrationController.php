<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer')) {
            $registrations = Registration::with(['event.venue', 'user'])
                ->latest()
                ->paginate(10);
        } else {
            $registrations = Registration::with(['event.venue', 'user'])
                ->where('user_id', Auth::id())
                ->latest()
                ->paginate(10);
        }
        return view('registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $events = Event::where('start_date', '>=', now())
            ->where('status', 'upcoming')
            ->get();
        return view('registrations.create', compact('events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'payment_method' => 'nullable|string',
        ]);

        $event = Event::findOrFail($validated['event_id']);
        
        if ($event->registrations()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        if ($event->available_seats <= 0) {
            return back()->with('error', 'This event is fully booked.');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'confirmed';
        $validated['payment_status'] = 'paid';

        Registration::create($validated);
        
        return redirect()->route('registrations.index')->with('success', 'Registration successful!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer') && $registration->user_id !== auth()->id()) {
            abort(403);
        }
        $registration->load(['event.venue', 'attendees']);
        return view('registrations.show', compact('registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }
        $events = Event::all();
        return view('registrations.edit', compact('registration', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }

        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'payment_method' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,cancelled',
            'payment_status' => 'required|in:pending,paid,refunded',
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')->with('success', 'Registration updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }

        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Registration deleted successfully.');
    }
}
