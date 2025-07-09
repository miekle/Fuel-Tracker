@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Drivers</h2>
    @role('admin')
    <a href="{{ route('drivers.create') }}" class="btn btn-primary mb-3">Add Driver</a>
    @endrole

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Driver Code</th>
                <th>Full Name</th>
                <th>Date Employed</th>
                <th>Department</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->driver_code }}</td>
                <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
                <td>{{ \Carbon\Carbon::parse($driver->employment_date)->format('F Y') }}</td>
                <td>
                    {{ optional($driver->department)->department_code }} -
                    {{ optional($driver->department)->name }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
