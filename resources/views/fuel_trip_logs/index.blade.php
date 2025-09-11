@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        min-height: 100vh;
        background-attachment: fixed;
    }
    th, td {
            text-align: center;
    }
    .page-title {
        font-weight: 700;
        font-size: 1.6rem;
        color: #333;
    }
    .card {
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border: none;
        background: #fff;
    }
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }
    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 320px;
    }
    .search-wrapper input {
        padding-left: 2.2rem;
        border-radius: 8px;
    }
    .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #6c757d;
    }
    .table {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .table thead {
        background: #f1f3f5;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(13,110,253,0.06);
        transition: background 0.2s ease;
    }
    .badge {
        border-radius: 20px;
        font-size: 0.75rem;
        padding: 0.4em 0.7em;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .export-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Fuel Trip Logs</h2>

        @role('staff')
        <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Log
        </a>
        @endrole
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅ Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Enhanced Status Filter -->
                <div class="btn-group filter-toggle" role="group" aria-label="Status filter">
                    <a href="{{ route('fuel_trip_logs.index', ['status' => 'pending']) }}"
                       class="btn btn-sm {{ ($status ?? 'pending') === 'pending' ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="bi bi-hourglass-split"></i> Pending 
                        <span class="badge bg-light text-primary ms-1">{{ $pendingCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('fuel_trip_logs.index', ['status' => 'confirmed']) }}"
                       class="btn btn-sm {{ ($status ?? 'pending') === 'confirmed' ? 'btn-success' : 'btn-outline-success' }}">
                        <i class="bi bi-check-circle"></i> Confirmed 
                        <span class="badge bg-light text-success ms-1">{{ $confirmedCount ?? 0 }}</span>
                    </a>
                </div>

                <div class="search-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" id="search-input" class="form-control" placeholder="Search logs...">
                </div>
            </div>

            <div class="export-buttons">
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#exportDateModal">
                    <i class="bi bi-calendar-range"></i> Export by Date
                </button>

                <a href="{{ route('fuel_trip_logs.export_pdf', ['status' => request('status', 'pending')]) }}" class="btn btn-secondary">
                    <i class="bi bi-download"></i> Export All
                </a>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle" id="logs-table">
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
                    <th>Recorded By</th>
                    <th>Status</th>
                    @if(($status ?? 'pending') !== 'confirmed')
                        <th>Remarks</th>
                        @role('staff|accountant')<th>Action</th>@endrole
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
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
                    <td>{{ $log->recorder->first_name }} {{ $log->recorder->last_name }} - {{ $log->recorder->department->department_code ?? 'N/A' }}</td>
                    <td>
                        <span class="badge bg-{{ 
                            $log->status === 'confirmed' ? 'success' : (
                            $log->status === 'cancelled' ? 'danger' : 'secondary') 
                        }}">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>

                    @if(($status ?? 'pending') !== 'confirmed')
                        <td class="text-center">
                            @if($log->remarks)
                                <i class="bi bi-journals" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $log->remarks }}"></i>
                            @else
                                N/A
                            @endif
                        </td>

                        @role('staff')
                        <td>
                            @if($log->status === 'pending' && $log->recorded_by === Auth::id())
                                <a href="{{ route('fuel_trip_logs.edit', $log->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            @endif
                        </td>
                        @endrole

                        @role('accountant')
                        <td>
                            @if($log->status === 'pending')
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#updateStatusModal-{{ $log->id }}">
                                    <i class="bi bi-pencil-square"></i> Update
                                </button>
                            @endif
                        </td>
                        @endrole
                    @endif
                </tr>

                <!-- Accountant Update Modal -->
                @role('accountant')
                @if($log->status === 'pending')
                <div class="modal fade" id="updateStatusModal-{{ $log->id }}" tabindex="-1"
                     aria-labelledby="updateStatusModalLabel-{{ $log->id }}" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('fuel_trip_logs.updateStatus', $log->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="updateStatusModalLabel-{{ $log->id }}">
                                    Update Status - Trip #{{ $log->trip_ticket_number }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body d-flex flex-column gap-3">
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $log->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $log->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ $log->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <input type="text" name="remarks" class="form-control" placeholder="Remarks" value="{{ $log->remarks }}">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check2-circle"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                  </div>
                </div>
                @endif
                @endrole

                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Export Date Modal -->
<div class="modal fade" id="exportDateModal" tabindex="-1" aria-labelledby="exportDateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="export-date-form" action="{{ route('fuel_trip_logs.exportByDate', ['status' => request('status', 'pending')]) }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title" id="exportDateModalLabel">Export Logs by Date Range</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body d-flex flex-column gap-3">
            <input type="date" name="start_date" class="form-control" required>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-calendar-range"></i> Export
            </button>
        </div>
    </form>
  </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#logs-table tbody tr');

    // Search filter
    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    // Enable Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
