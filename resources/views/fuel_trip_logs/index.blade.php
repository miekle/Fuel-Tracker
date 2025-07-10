@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Fuel Trip Logs</h2>

    {{-- ✅ Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @role('staff')
    <div class="mb-3">
        <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-primary">Add Fuel Trip Log</a>
    </div>
    @endrole

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Trip Ticket #</th>
                <th>Vehicle</th>
                <th>Driver</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Time Used</th>
                <th>Liters</th>
                <th>Cost</th>
                <th>Status</th>
                @role('accountant')<th>Action</th>@endrole
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->trip_ticket_number }}</td>
                <td>{{ $log->vehicle->vehicle_code }} - {{ $log->vehicle->name }}</td>
                <td>{{ $log->driver->driver_code }} - {{ $log->driver->name }}</td>
                <td>{{ $log->place_visited }}</td>
                <td>{{ \Carbon\Carbon::parse($log->date_fueled)->format('F d, Y') }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($log->time_departed)->format('h:i A') }}
                    to
                    {{ \Carbon\Carbon::parse($log->time_returned)->format('h:i A') }}
                </td>
                <td>{{ number_format($log->liters, 2) }} L</td>
                <td>₱{{ number_format($log->cost, 2) }}</td>
                <td>
                    <span class="badge bg-{{ 
                        $log->status === 'confirmed' ? 'success' : (
                        $log->status === 'cancelled' ? 'danger' : 'secondary') 
                    }}">
                        {{ ucfirst($log->status) }}
                    </span>
                </td>

                @role('accountant')
                <td>
                    <a href="{{ route('fuel_trip_logs.edit', $log->id) }}" class="btn btn-sm btn-outline-primary">
                        Edit
                    </a>
                </td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
