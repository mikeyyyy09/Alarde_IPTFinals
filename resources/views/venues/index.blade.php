@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Venues</h1>
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer'))
            <a href="{{ route('venues.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Create Venue</a>
            @endif
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Events</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($venues as $venue)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $venue->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $venue->address }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $venue->city }}, {{ $venue->state }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $venue->capacity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $venue->events_count ?? $venue->events->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('venues.show', $venue) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('organizer'))
                            <a href="{{ route('venues.edit', $venue) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $venues->links() }}
        </div>
    </div>
</div>
@endsection
