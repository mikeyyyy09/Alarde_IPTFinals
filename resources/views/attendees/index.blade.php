@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Attendees</h1>
            <a href="{{ route('attendees.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Add Attendee</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Badge Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($attendees as $attendee)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $attendee->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->phone ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->company ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->registration->event->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->badge_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('attendees.show', $attendee) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                            @if(auth()->user()->hasRole('admin') || $attendee->registration->user_id === auth()->id())
                            <a href="{{ route('attendees.edit', $attendee) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $attendees->links() }}
        </div>
    </div>
</div>
@endsection
