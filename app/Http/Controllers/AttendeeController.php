<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Registration;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->hasRole('admin')) {
            $attendees = Attendee::with(['registration.event', 'registration.user'])
                ->latest()
                ->paginate(10);
        } else {
            $attendees = Attendee::with(['registration.event', 'registration.user'])
                ->whereHas('registration', function ($query) {
                    $query->where('user_id', auth()->id());
                })
                ->latest()
                ->paginate(10);
        }

        return view('attendees.index', compact('attendees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $registrations = Registration::where('user_id', auth()->id())->get();
        return view('attendees.create', compact('registrations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['badge_number'] = 'BADGE-' . uniqid();
        
        Attendee::create($validated);
        
        return redirect()->route('attendees.index')->with('success', 'Attendee added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendee $attendee)
    {
        if (!auth()->user()->hasRole('admin') && $attendee->registration->user_id !== auth()->id()) {
            abort(403);
        }
        $attendee->load(['registration.event', 'registration.user']);
        return view('attendees.show', compact('attendee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendee $attendee)
    {
        if (!auth()->user()->hasRole('admin') && $attendee->registration->user_id !== auth()->id()) {
            abort(403);
        }
        return view('attendees.edit', compact('attendee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendee $attendee)
    {
        if (!auth()->user()->hasRole('admin') && $attendee->registration->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $attendee->update($validated);
        return redirect()->route('attendees.index')->with('success', 'Attendee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendee $attendee)
    {
        if (!auth()->user()->hasRole('admin') && $attendee->registration->user_id !== auth()->id()) {
            abort(403);
        }
        $attendee->delete();
        return redirect()->route('attendees.index')->with('success', 'Attendee deleted successfully.');
    }
}
