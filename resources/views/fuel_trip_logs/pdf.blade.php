<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fuel Trip Logs</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            height: 80px;
            margin-bottom: 5px;
        }

        .header h1 {
            font-size: 18px;
            margin: 5px 0 2px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            color: #666;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px 5px;
            text-align: center;
            vertical-align: top;
        }

        th {
            background-color: #e8e8e8;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }

        tbody tr:nth-child(odd) {
            background-color: #fdfdfd;
        }

        .status-confirmed {
            color: green;
            font-weight: bold;
        }

        .status-cancelled {
            color: red;
            font-weight: bold;
        }

        .status-pending {
            color: #777;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        <h1>Fuel Trip Logs Report</h1>
        <h3>Prepared by {{ $department->name ?? '' }}</h3>
        <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Trip Ticket #</th>
                <th>Delivery Receipt #</th>
                <th>Purchase Order</th>
                <th>Date</th>
                <th>Vehicle</th>
                <th>Driver</th>
                <th>Department</th>
                <th>Time Used</th>
                <th>Odometer (Start → End)</th>
                <th>Distance</th>
                <th>Route/Destination</th>
                <th>Fuel Used</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $log)
                <tr>
                    <td>{{ $log->trip_ticket_number ?? 'N/A' }}</td>
                    <td>{{ $log->delivery_receipt_number ?? 'N/A' }}</td>
                    <td>{{ $log->purchaseOrder->purchase_order_number ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->date_fueled)->format('M d, Y') }}</td>
                    <td>{{ $log->vehicle->brand }} {{ $log->vehicle->model }} ({{ $log->vehicle->plate_number }})</td>
                    <td>{{ $log->driver->name }} ({{ $log->driver->driver_code }})</td>
                    <td>{{ $log->department->department_code ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->time_departed)->format('g:i A') }} – {{ \Carbon\Carbon::parse($log->time_returned)->format('g:i A') }}</td>
                    <td>
                        @if(!is_null($log->start_odometer) && !is_null($log->end_odometer))
                            {{ number_format($log->start_odometer) }} → {{ number_format($log->end_odometer) }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if(!is_null($log->start_odometer) && !is_null($log->end_odometer))
                            {{ number_format(max(0, $log->end_odometer - $log->start_odometer)) }} km
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $log->place_visited }}</td>
                    <td>{{ ucfirst($log->fuel_type) }} {{ number_format($log->liters, 2) }}L / ₱{{ number_format($log->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
