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

        /* Receipt-style Summary */
        .summary-container {
            margin-top: 30px;
        }

        .summary-box {
            width: 360px;
            border: 1px solid #444;
            padding: 8px 10px;
            background-color: #fafafa;
            margin-left: auto;
        }

        .summary-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-size: 12px;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .receipt-table th,
        .receipt-table td {
            border-bottom: 1px dashed #888;
            padding: 4px 2px;
            font-size: 11px;
            text-align: right;
        }

        .receipt-table th:first-child,
        .receipt-table td:first-child {
            text-align: left;
        }

        .receipt-table th {
            background: none;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #444;
        }

        .overall-summary {
            font-weight: bold;
            border-top: 2px solid #444;
            margin-top: 8px;
            padding-top: 6px;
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

    @if ($logs->isEmpty())
        <div class="alert alert-secondary text-center" role="alert" style="margin-top:20px;">
            No fuel trip logs found for the selected criteria.
        </div>
    @else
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
                    <th>Fuel Consumption</th>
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
                        <td>
                            @if($log->status !== 'confirmed')
                                Subject for Approval
                            @else
                                {{ ucfirst($log->fuel_type) }} {{ number_format($log->liters, 2) }}L / ₱{{ number_format($log->amount, 2) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Receipt-style Summary -->
    <div class="summary-container">
        <div class="summary-box">
            <div class="summary-title">Summary by Purchase Order / Fuel Type</div>

            @foreach ($summary['po_summaries'] as $poId => $fuelBlocks)
                @foreach ($fuelBlocks as $block)
                    <table class="receipt-table" style="margin-top:12px;">
                        <thead>
                            <tr>
                                <th colspan="4">PO {{ $block['po_number'] }} — {{ $block['fuel_type'] }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($block['rows'] as $row)
                                <tr>
                                    <td>{{ $row['label'] }}</td>
                                    <td>{{ number_format($row['liters'], 2) }} L</td>
                                    <td colspan="2">₱{{ number_format($row['amount'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @endforeach

            <div class="overall-summary">
                <div class="summary-title" style="margin-bottom:4px;">Fuel Totals</div>
                <table class="receipt-table" style="border-top: none;">
                    <tbody>
                        <tr>
                            <td style="text-align:left;">Gasoline Total</td>
                            <td style="text-align:right;" colspan="3">
                                {{ number_format($summary['fuel_totals']['gasoline']['liters'], 2) }} L /
                                ₱{{ number_format($summary['fuel_totals']['gasoline']['amount'], 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:left;">Diesel Total</td>
                            <td style="text-align:right;" colspan="3">
                                {{ number_format($summary['fuel_totals']['diesel']['liters'], 2) }} L /
                                ₱{{ number_format($summary['fuel_totals']['diesel']['amount'], 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
