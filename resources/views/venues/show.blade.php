@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('venues.index') }}" class="text-indigo-600 hover:text-indigo-900">← Back to Venues</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if($venue->image)
            <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}" class="w-full h-64 object-cover">
            @endif
            
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $venue->name }}</h1>
                        <p class="text-gray-600 mt-2">{{ $venue->address }}, {{ $venue->city }}, {{ $venue->state }}</p>
                    </div>
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer'))
                    <a href="{{ route('venues.edit', $venue) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div>
                        <h3 class="font-semibold text-gray-900">Capacity</h3>
                        <p class="text-gray-600">{{ $venue->capacity }} people</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Total Events</h3>
                        <p class="text-gray-600">{{ $venue->events->count() }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Facilities</h3>
                        <p class="text-gray-600">{{ $venue->facilities ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Location</h3>
                        <p class="text-gray-600">{{ $venue->latitude ?? 'N/A' }}, {{ $venue->longitude ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Events at this Venue</h3>
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($venue->events as $event)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $event->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $event->start_date->format('M d, Y - g:i A') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($event->status === 'upcoming') bg-green-100 text-green-800
                                            @elseif($event->status === 'ongoing') bg-blue-100 text-blue-800
                                            @elseif($event->status === 'completed') bg-gray-100 text-gray-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($event->status) }}
                                        </span>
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
</div>
@endsection
