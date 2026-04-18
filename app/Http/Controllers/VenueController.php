<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class VenueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $venues = Venue::withCount('events')->paginate(10);
        return view('venues.index', compact('venues'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }
        return view('venues.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:20',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('venues', 'public');
            $validated['image'] = $imagePath;
        }

        Venue::create($validated);

        return redirect()->route('venues.index')->with('success', 'Venue created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Venue $venue)
     {
        $venue->load('events');
        return view('venues.show', compact('venue'));
     }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venue $venue)
     {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }
        return view('venues.edit', compact('venue'));
     }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venue $venue)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:20',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($request->hasFile('image')) {
            if ($venue->image) {
                Storage::disk('public')->delete($venue->image);
            }
            $imagePath = $request->file('image')->store('venues', 'public');
            $validated['image'] = $imagePath;
        }

        $venue->update($validated);

        return redirect()->route('venues.index')->with('success', 'Venue updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venue $venue)
     {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('organizer')) {
            abort(403);
        }

        if ($venue->image) {
            Storage::disk('public')->delete($venue->image);
        }
        $venue->delete();
        return redirect()->route('venues.index')->with('success', 'Venue deleted successfully.');
     }
}
