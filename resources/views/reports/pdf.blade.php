<!DOCTYPE html>
<html>
<head>
    <title>Events Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Events Report</h1>
    <p>Generated on: {{ now()->format('F j, Y - g:i A') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Capacity</th>
                <th>Registrations</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td>{{ $event->name }}</td>
                <td>{{ $event->venue->name }}</td>
                <td>{{ $event->start_date->format('M d, Y - g:i A') }}</td>
                <td>{{ $event->capacity }}</td>
                <td>{{ $event->registrations_count }}</td>
                <td>${{ number_format($event->price, 2) }}</td>
                <td>{{ ucfirst($event->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
