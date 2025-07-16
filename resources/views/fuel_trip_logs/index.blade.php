@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Fuel Trip Logs</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-3">
        <input type="text" name="search" id="search-input" class="form-control" placeholder="Search by any column...">
    </div>

    @role('staff')
    <div class="mb-3">
        <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-primary">Add Fuel Trip Log</a>
    </div>
    @endrole

    <table class="table table-bordered table-hover" id="logs-table">
        <thead>
            <tr>
                <th>Trip Ticket #</th>
                <th>Date</th>
                <th>Vehicle</th>
                <th>Driver</th>
                <th>Department</th>
                <th>Time Used</th>
                <th>Route/Destination</th>
                <th>Fuel Used</th>
                <th>Recorded By</th>
                <th>Status</th>
                @role('staff|accountant')<th>Action</th>@endrole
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
                <td>{{ \Carbon\Carbon::parse($log->time_departed)->format('h:i A') }} to {{ \Carbon\Carbon::parse($log->time_returned)->format('h:i A') }}</td>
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
                @role('staff|accountant')
                <td>
                    <a href="{{ route('fuel_trip_logs.edit', $log->id) }}" class="btn btn-sm btn-outline-primary">
                        Edit
                    </a>
                    <a href="{{ route('fuel_trip_logs.export_pdf') }}" class="btn btn-outline-danger mb-3">Export to PDF</a>
                </td>
                @endrole
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#logs-table tbody tr');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
});
</script>
@endsection
