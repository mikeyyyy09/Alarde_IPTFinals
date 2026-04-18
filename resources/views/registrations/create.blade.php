@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Register for Event</h1>
            
            <form method="POST" action="{{ route('registrations.store') }}">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="event_id" class="block text-sm font-medium text-gray-700">Select Event</label>
                        <select id="event_id" name="event_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select an event</option>
                            @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->name }} - {{ $event->start_date->format('M d, Y - g:i A') }} (Available: {{ $event->capacity - $event->registrations()->where('status', 'confirmed')->count() }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                        <select id="payment_method" name="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select payment method</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="paypal">PayPal</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('registrations.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Register</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
