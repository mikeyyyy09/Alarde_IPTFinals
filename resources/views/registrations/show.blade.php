@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('registrations.index') }}" class="text-indigo-600 hover:text-indigo-900">← Back to Registrations</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Registration Details</h1>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <h3 class="font-semibold text-gray-900">Event</h3>
                        <p class="text-gray-600">{{ $registration->event->name }}</p>
                        <p class="text-gray-600">{{ $registration->event->start_date->format('M d, Y - g:i A') }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Venue</h3>
                        <p class="text-gray-600">{{ $registration->event->venue->name }}</p>
                        <p class="text-gray-600">{{ $registration->event->venue->address }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Status</h3>
                        <p class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $registration->status)) }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Payment Status</h3>
                        <p class="text-gray-600">{{ ucfirst($registration->payment_status) }}</p>
                        @if($registration->payment_method)
                        <p class="text-gray-600">Method: {{ ucfirst(str_replace('_', ' ', $registration->payment_method)) }}</p>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Check-in Time</h3>
                        <p class="text-gray-600">{{ $registration->check_in_time ? $registration->check_in_time->format('M d, Y - g:i A') : 'Not checked in' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Check-out Time</h3>
                        <p class="text-gray-600">{{ $registration->check_out_time ? $registration->check_out_time->format('M d, Y - g:i A') : 'Not checked out' }}</p>
                    </div>
                </div>

                @if($registration->attendees->count() > 0)
                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Attendees</h3>
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Badge Number</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($registration->attendees as $attendee)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $attendee->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->company ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $attendee->badge_number ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
