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

    <form id="export-form" action="{{ route('fuel_trip_logs.export_selected') }}" method="POST">
        @csrf

        <div class="d-flex justify-content-between align-items-center mb-3">
            <input type="text" name="search" id="search-input" class="form-control w-50" placeholder="Search by any column...">

            <div>
                <button type="submit" class="btn btn-danger me-2">
                    <i class="bi bi-file-earmark-pdf"></i> Export Selected to PDF
                </button>
                <a href="{{ route('fuel_trip_logs.export_pdf') }}" class="btn btn-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> Export All
                </a>
            </div>
        </div>

        @role('staff')
        <div class="mb-3">
            <a href="{{ route('fuel_trip_logs.create') }}" class="btn btn-primary">Add Fuel Trip Log</a>
        </div>
        @endrole

        <table class="table table-striped table-hover" id="logs-table">
            <thead class="table-light">
                <tr>
                    <th><input type="checkbox" id="select-all"></th>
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
                    <th>Remarks</th>
                    @role('staff|accountant')<th>Action</th>@endrole
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td><input type="checkbox" name="log_ids[]" value="{{ $log->id }}"></td>
                    <td>{{ $log->trip_ticket_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->date_fueled)->format('F d, Y') }}</td>
                    <td>{{ $log->vehicle->brand }} {{ $log->vehicle->model }} ({{ $log->vehicle->plate_number }})</td>
                    <td>{{ $log->driver->name }} ({{ $log->driver->driver_code }})</td>
                    <td>{{ $log->department->department_code ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->time_departed)->format('g:i A') }} to {{ \Carbon\Carbon::parse($log->time_returned)->format('g:i A') }}</td>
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
                    <td>{{ $log->remarks ?? '-' }}</td>

                    @role('staff')
                    <td>
                        @if($log->status === 'pending' && $log->recorded_by === Auth::id())
                            <a href="{{ route('fuel_trip_logs.edit', $log->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @endif
                    </td>
                    @endrole

                    @role('accountant')
                    <td>
                        @if($log->status === 'pending')
                            <a href="{{ route('fuel_trip_logs.edit_status', $log->id) }}" class="btn btn-sm btn-outline-primary">Edit Status</a>
                        @endif
                    </td>
                    @endrole
                </tr>
                @endforeach
            </tbody>
        </table>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#logs-table tbody tr');
    const selectAll = document.getElementById('select-all');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    selectAll.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('input[name="log_ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
});
</script>
@endsection
