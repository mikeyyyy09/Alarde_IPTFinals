<!DOCTYPE html>
<html>
<head>
    <title>Event Report: {{ $event->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        h2 { color: #666; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Event Report: {{ $event->name }}</h1>
    <p>Generated on: {{ now()->format('F j, Y - g:i A') }}</p>
    
    <div class="info-grid">
        <div>
            <h2>Event Details</h2>
            <p><strong>Name:</strong> {{ $event->name }}</p>
            <p><strong>Date:</strong> {{ $event->start_date->format('F j, Y - g:i A') }}</p>
            <p><strong>End Time:</strong> {{ $event->end_date->format('g:i A') }}</p>
            <p><strong>Capacity:</strong> {{ $event->registrations()->where('status', 'confirmed')->count() }} / {{ $event->capacity }}</p>
            <p><strong>Price:</strong> ${{ number_format($event->price, 2) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($event->status) }}</p>
        </div>
        <div>
            <h2>Venue Details</h2>
            <p><strong>Name:</strong> {{ $event->venue->name }}</p>
            <p><strong>Address:</strong> {{ $event->venue->address }}</p>
            <p><strong>City:</strong> {{ $event->venue->city }}, {{ $event->venue->state }} {{ $event->venue->zip_code }}</p>
            <p><strong>Venue Capacity:</strong> {{ $event->venue->capacity }}</p>
        </div>
    </div>
    
    <h2>Registrations</h2>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Status</th>
                <th>Check-in Time</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($event->registrations as $registration)
            <tr>
                <td>{{ $registration->user->name }}</td>
                <td>{{ $registration->user->email }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $registration->status)) }}</td>
                <td>{{ $registration->check_in_time ? $registration->check_in_time->format('M d, Y g:i A') : 'Not checked in' }}</td>
                <td>{{ ucfirst($registration->payment_status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
