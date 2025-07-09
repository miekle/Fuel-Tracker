@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Vehicles</h2>

    @role('admin')
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary mb-3">Add Vehicle</a>
    @endrole

    <table class="table table-bordered">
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
@endsection
