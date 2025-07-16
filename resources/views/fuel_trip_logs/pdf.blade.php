<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fuel Trip Logs</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 5px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Fuel Trip Logs Report</h2>
    <table>
        <thead>
            <tr>
                <th>Trip Ticket #</th>
                <th>Date</th>
                <th>Vehicle</th>
                <th>Driver</th>
                <th>Department</th>
                <th>Time Used</th>
                <th>Route</th>
                <th>Fuel Used</th>
                <th>Recorded By</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->trip_ticket_number }}</td>
                <td>{{ \Carbon\Carbon::parse($log->date_fueled)->format('F d, Y') }}</td>
                <td>{{ $log->vehicle->brand }} {{ $log->vehicle->model }} ({{ $log->vehicle->plate_number }})</td>
                <td>{{ $log->driver->name }} ({{ $log->driver->driver_code }})</td>
                <td>{{ $log->driver->department->department_code ?? 'N/A' }}</td>
                <td>{{ $log->time_departed }} to {{ $log->time_returned }}</td>
                <td>{{ $log->place_visited }}</td>
                <td>{{ ucfirst($log->fuel_type) }} {{ number_format($log->liters, 2) }}L / ₱{{ number_format($log->amount, 2) }}</td>
                <td>{{ $log->recorder->first_name }} {{ $log->recorder->last_name }} - {{ $log->recorder->department->department_code ?? 'N/A' }}</td>
                <td>{{ ucfirst($log->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
