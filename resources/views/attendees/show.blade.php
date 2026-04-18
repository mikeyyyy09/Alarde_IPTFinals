@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('attendees.index') }}" class="text-indigo-600 hover:text-indigo-900">← Back to Attendees</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Attendee Details</h1>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <h3 class="font-semibold text-gray-900">Name</h3>
                        <p class="text-gray-600">{{ $attendee->name }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Email</h3>
                        <p class="text-gray-600">{{ $attendee->email }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Phone</h3>
                        <p class="text-gray-600">{{ $attendee->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Company</h3>
                        <p class="text-gray-600">{{ $attendee->company ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Job Title</h3>
                        <p class="text-gray-600">{{ $attendee->job_title ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Badge Number</h3>
                        <p class="text-gray-600">{{ $attendee->badge_number ?? 'N/A' }}</p>
                    </div>
                    <div class="col-span-2">
                        <h3 class="font-semibold text-gray-900">Notes</h3>
                        <p class="text-gray-600">{{ $attendee->notes ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Event Information</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-900">Event</h3>
                            <p class="text-gray-600">{{ $attendee->registration->event->name }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Date</h3>
                            <p class="text-gray-600">{{ $attendee->registration->event->start_date->format('M d, Y - g:i A') }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Venue</h3>
                            <p class="text-gray-600">{{ $attendee->registration->event->venue->name }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Registered By</h3>
                            <p class="text-gray-600">{{ $attendee->registration->user->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
