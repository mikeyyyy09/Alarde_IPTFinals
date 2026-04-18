@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('events.index') }}" class="text-indigo-600 hover:text-indigo-900">← Back to Events</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-64 object-cover">
            @endif
            
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $event->name }}</h1>
                        <p class="text-gray-600 mt-2">{{ $event->description }}</p>
                    </div>
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer'))
                    <a href="{{ route('events.edit', $event) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div>
                        <h3 class="font-semibold text-gray-900">Venue</h3>
                        <p class="text-gray-600">{{ $event->venue->name }}</p>
                        <p class="text-gray-600">{{ $event->venue->address }}, {{ $event->venue->city }}, {{ $event->venue->state }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Date & Time</h3>
                        <p class="text-gray-600">{{ $event->start_date->format('F j, Y - g:i A') }}</p>
                        <p class="text-gray-600">to {{ $event->end_date->format('g:i A') }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Capacity</h3>
                        <p class="text-gray-600">{{ $event->registrations()->where('status', 'confirmed')->count() }} / {{ $event->capacity }} registered</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Price</h3>
                        <p class="text-gray-600">${{ number_format($event->price, 2) }}</p>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Registrations</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-in</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($event->registrations as $registration)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $registration->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($registration->status) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $registration->check_in_time ? $registration->check_in_time->format('M d, Y g:i A') : 'Not checked in' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(!$registration->isCheckedIn())
                                    <form method="POST" action="{{ route('registrations.check-in', $registration) }}">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-md hover:bg-green-700 text-sm">Check In</button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('registrations.check-out', $registration) }}">
                                        @csrf
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 text-sm">Check Out</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection