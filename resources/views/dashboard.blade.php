@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        background-attachment: fixed;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }
    .card-header {
        font-weight: 700;
        font-size: 0.9rem;
        background: rgba(0,0,0,0.03);
        border-bottom: none;
        border-radius: 15px 15px 0 0;
        color: #495057;
    }
    .card-body {
        color: #343a40;
    }
    .bg-primary-soft {
        background: linear-gradient(145deg, #d6e9ff, #cce5ff);
        color: #004085;
    }
    .bg-success-soft {
        background: linear-gradient(145deg, #d9f2e3, #d4edda);
        color: #155724;
    }
    .bg-warning-soft {
        background: linear-gradient(145deg, #fff7dc, #fff3cd);
        color: #856404;
    }
    .btn {
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn i {
        margin-right: 6px;
    }
    .btn-outline-primary:hover {
        background-color: #004085;
        color: white;
    }
    .btn-outline-warning:hover {
        background-color: #856404;
        color: white;
    }
    .btn-outline-success:hover {
        background-color: #155724;
        color: white;
    }
    .btn-outline-dark:hover {
        background-color: #343a40;
        color: white;
    }
    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: rgba(0,0,0,.02);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    .badge {
        border-radius: 50px;
        padding: 0.45em 0.75em;
        font-size: 0.85rem;
    }
    /* Prevent table headers from being all uppercase */
    .table thead th {
        text-transform: none;
    }
</style>

<div class="container-fluid mt-4">
    <h2 class="mb-4 fw-bold">📊 Dashboard</h2>

    @if (session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-primary-soft">
                <div class="card-header">Total Vehicles</div>
                <div class="card-body">
                    <h5 class="card-title display-6">{{ $totalVehicles ?? 0 }}</h5>
                    <p class="card-text">Registered vehicles in the system.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success-soft">
                <div class="card-header">Total Drivers</div>
                <div class="card-body">
                    <h5 class="card-title display-6">{{ $totalDrivers ?? 0 }}</h5>
                    <p class="card-text">Active drivers on record.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning-soft">
                <div class="card-header">Pending Fuel Trip Logs</div>
                <div class="card-body">
                    <h5 class="card-title display-6">
                        {{ $pendingTrips ?? ($totalTripLogs - ($recentTrips->where('status', 'confirmed')->count() ?? 0)) }}
                    </h5>
                    <p class="card-text">Logs awaiting confirmation.</p>
                </div>
            </div>
        </div>
    </div>

    <h4 class="mb-3 fw-semibold">⚡ Quick Links</h4>
    <div class="row g-3 mb-5">
        @role('admin')
            <div class="col-md-3">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100"><i class="bi bi-truck"></i> Manage Vehicles</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100"><i class="bi bi-fuel-pump"></i> View Fuel Logs</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100"><i class="bi bi-person-badge"></i> Manage Drivers</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('users.index') }}" class="btn btn-outline-warning w-100"><i class="bi bi-people"></i> Manage Users</a>
            </div>
        @endrole

        @role('staff')
            <div class="col-md-3">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100"><i class="bi bi-truck"></i> Manage Vehicles</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-outline-warning w-100"><i class="bi bi-plus-circle"></i> Add Fuel Log</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100"><i class="bi bi-fuel-pump"></i> View Fuel Logs</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100"><i class="bi bi-person-badge"></i> Manage Drivers</a>
            </div>
        @endrole

        @role('accountant')
            <div class="col-md-4">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100"><i class="bi bi-clipboard-check"></i> Audit Fuel Logs</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100"><i class="bi bi-truck"></i> View Vehicles</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100"><i class="bi bi-person-badge"></i> View Drivers</a>
            </div>
        @endrole
    </div>

    <h4 class="mb-3 fw-semibold">🛠 Recent Fuel Trip Logs</h4>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Trip Ticket #</th>
                    <th>Date</th>
                    <th>Vehicle</th>
                    <th>Driver</th>
                    <th>Time Used</th>
                    <th>Destination</th>
                    <th>Fuel Used</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentTrips as $trip)
                    <tr>
                        <td>{{ $trip->trip_ticket_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($trip->date_fueled)->format('m/d/Y') }}</td>
                        <td>
                            {{ $trip->vehicle->brand ?? '' }} {{ $trip->vehicle->model ?? '' }}
                            ({{ $trip->vehicle->plate_number ?? 'N/A' }})
                        </td>
                        <td>
                            {{ $trip->driver->first_name ?? '' }} {{ $trip->driver->last_name ?? '' }}
                            ({{ $trip->driver->driver_code ?? '' }})
                        </td>
                        <td>{{ \Carbon\Carbon::parse($trip->time_departed)->format('g:i A') }} – {{ \Carbon\Carbon::parse($trip->time_returned)->format('g:i A') }}</td>
                        <td>{{ $trip->place_visited }}</td>
                        <td>{{ ucfirst($trip->fuel_type) }} {{ $trip->liters }}L / ₱{{ number_format($trip->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $trip->status === 'confirmed' ? 'success' : ($trip->status === 'cancelled' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($trip->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No recent fuel trip logs available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
