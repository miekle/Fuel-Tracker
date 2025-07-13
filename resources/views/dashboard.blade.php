@extends('layouts.app')

@section('content')
<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-header {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.9rem;
        background-color: rgba(0,0,0,0.05);
        border-bottom: none;
        border-radius: 12px 12px 0 0;
        color: #333;
    }
    .card-body {
        color: #333;
    }
    .bg-primary-soft {
        background-color: #cce5ff;
        color: #004085;
    }
    .bg-success-soft {
        background-color: #d4edda;
        color: #155724;
    }
    .bg-warning-soft {
        background-color: #fff3cd;
        color: #856404;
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
        background-color: rgba(0,0,0,.03);
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4">Dashboard</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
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

    {{-- Quick Links --}}
    <h4 class="mb-3">Quick Links</h4>
    <div class="row g-3 mb-5">
        @role('admin')
            <div class="col-md-3">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100">Manage Vehicles</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100">View Fuel Logs</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100">Manage Drivers</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('users.index') }}" class="btn btn-outline-warning w-100">Manage Users</a>
            </div>
        @endrole

        @role('staff')
            <div class="col-md-3">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100">Manage Vehicles</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-outline-warning w-100">Add Fuel Log</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100">View Fuel Logs</a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100">Manage Drivers</a>
            </div>
        @endrole

        @role('accountant')
            <div class="col-md-4">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-success w-100">Audit Fuel Logs</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary w-100">View Vehicles</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-dark w-100">View Drivers</a>
            </div>
        @endrole
    </div>

    {{-- Recent Fuel Trip Logs --}}
    <h4 class="mb-3">Recent Fuel Trip Logs</h4>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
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
                    <th>Action</th>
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
                        <td>{{ $trip->time_departed }}–{{ $trip->time_returned }}</td>
                        <td>{{ $trip->place_visited }}</td>
                        <td>{{ ucfirst($trip->fuel_type) }} {{ $trip->liters }}L / ₱{{ number_format($trip->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $trip->status === 'confirmed' ? 'success' : ($trip->status === 'cancelled' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($trip->status) }}
                            </span>
                        </td>
                        <td>
                            @role('accountant')
                                <a href="{{ route('fuel_trip_logs.edit', $trip) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @endrole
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
@endsection
