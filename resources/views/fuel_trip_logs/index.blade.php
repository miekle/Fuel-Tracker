@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Fuel Trip Logs</h2>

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
                <td>{{ $log->date_fueled }}</td>
                <td>{{ $log->time_departed }} to {{ $log->time_returned }}</td>
                <td>{{ $log->liters }} L</td>
                <td>₱{{ number_format($log->cost, 2) }}</td>
                <td><span class="badge bg-{{ $log->status === 'confirmed' ? 'success' : ($log->status === 'cancelled' ? 'danger' : 'secondary') }}"> {{ ucfirst($log->status) }}</span></td>
                @role('accountant')
                <td>
                    <form action="{{ route('fuel_trip_logs.updateStatus', $log) }}" method="POST">
                        @csrf
                        <button name="status" value="confirmed" class="btn btn-success btn-sm">Confirm</button>
                        <button name="status" value="cancelled" class="btn btn-danger btn-sm">Cancel</button>
                    </form>
                </td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
