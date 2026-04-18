@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('reports.index') }}" class="text-indigo-600 hover:text-indigo-900">← Back to Reports</a>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Event Report: {{ $event->name }}</h1>
            <a href="{{ route('reports.event.pdf', $event) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Download PDF</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden mb-6">
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-900">Event Name</h3>
                        <p class="text-gray-600">{{ $event->name }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Venue</h3>
                        <p class="text-gray-600">{{ $event->venue->name }}</p>
                        <p class="text-gray-600">{{ $event->venue->address }}</p>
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
                    <div>
                        <h3 class="font-semibold text-gray-900">Status</h3>
                        <p class="text-gray-600">{{ ucfirst($event->status) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Registrations</h2>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($event->registrations as $registration)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $registration->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $registration->user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($registration->status === 'checked_in') bg-blue-100 text-blue-800
                                    @elseif($registration->status === 'checked_out') bg-gray-100 text-gray-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $registration->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $registration->check_in_time ? $registration->check_in_time->format('M d, Y g:i A') : 'Not checked in' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ ucfirst($registration->payment_status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
