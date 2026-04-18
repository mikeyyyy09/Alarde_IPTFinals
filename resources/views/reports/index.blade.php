@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Reports</h1>
            <a href="{{ route('reports.pdf') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Download PDF Report</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="text-sm font-medium text-gray-500">Total Events</div>
                    <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $events->count() }}</div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="text-sm font-medium text-gray-500">Total Venues</div>
                    <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $venues->count() }}</div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="text-sm font-medium text-gray-500">Total Registrations</div>
                    <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalRegistrations }}</div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="text-sm font-medium text-gray-500">Checked In</div>
                    <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $checkedInCount }}</div>
                </div>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-900 mb-4">Events Overview</h2>
        <div class="bg-white shadow rounded-lg overflow-hidden mb-8">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Venue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registrations</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($events as $event)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $event->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $event->venue->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $event->start_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $event->registrations_count }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('reports.event', $event) }}" class="text-indigo-600 hover:text-indigo-900">View Report</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection