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

        .summary-table {
            margin-top: 30px;
            font-size: 11px;
            border: none;
        }

        .summary-table th, .summary-table td {
            border: none;
            padding: 4px 2px;
            text-align: left;
        }

        .summary-table th {
            font-weight: bold;
        }

        .summary-line {
            border-top: 1px solid #000;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .summary-entry {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .summary-entry span {
            min-width: 120px;
            display: inline-block;
        }

        .overall-summary {
            margin-top: 10px;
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

    <!-- Detailed Logs Table -->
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

    <!-- Receipt-style Summary -->
    <div class="summary-line"></div>
    <h3>Summary by Purchase Order</h3>
    <div class="summary-table">
        @foreach ($logs->groupBy(fn($log) => $log->purchaseOrder->purchase_order_number ?? 'N/A') as $poNumber => $poLogs)
            <div class="summary-entry">
                <span>{{ $poNumber }}</span>
                <span>Total Liters: {{ number_format($poLogs->sum('liters'), 2) }} L</span>
                <span>Total Trips: {{ $poLogs->count() }}</span>
                <span>Total Fuel Used: {{ number_format($poLogs->sum('liters'), 2) }}L / ₱{{ number_format($poLogs->sum('amount'), 2) }}</span>
            </div>
        @endforeach
    </div>
    <div class="summary-line"></div>

    <!-- Overall Total Summary -->
    <div class="overall-summary">
        <div class="summary-entry">
            <span>Total Trips:</span>
            <span>{{ $logs->count() }}</span>
        </div>
        <div class="summary-entry">
            <span>Total Fuel Used:</span>
            <span>{{ number_format($logs->sum('liters'), 2) }}L / ₱{{ number_format($logs->sum('amount'), 2) }}</span>
        </div>
    </div>

</body>
</html>
