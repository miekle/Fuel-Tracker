@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Vehicles</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @role('admin|staff')
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary mb-3">Add Vehicle</a>
    @endrole

    {{-- 🔍 Search input --}}
    <div class="mb-3">
        <input type="text" id="search-input" class="form-control" placeholder="Search by any column...">
    </div>

    <table class="table table-bordered table-hover" id="vehicles-table">
        <thead>
            <tr>
                <th>Vehicle Code</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Plate Number</th>
                <th>OR/CR</th>
                <th>Department</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehicles as $vehicle)
            <tr>
                <td>{{ $vehicle->vehicle_code }}</td>
                <td>{{ $vehicle->brand }}</td>
                <td>{{ $vehicle->model }}</td>
                <td>{{ $vehicle->plate_number }}</td>
                <td>{{ $vehicle->orcr }}</td>
                <td>
                    @if($vehicle->department)
                        {{ $vehicle->department->department_code }} - {{ $vehicle->department->name }}
                    @else
                        <span class="text-danger">No Department</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#vehicles-table tbody tr');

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
