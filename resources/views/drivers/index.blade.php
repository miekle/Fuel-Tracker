@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Drivers</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @role('admin|staff')
    <a href="{{ route('drivers.create') }}" class="btn btn-primary mb-3">Add Driver</a>
    @endrole

    {{-- 🔍 Search bar --}}
    <div class="mb-3">
        <input type="text" id="search-input" class="form-control" placeholder="Search by any column...">
    </div>

    <table class="table table-bordered table-hover" id="drivers-table">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#drivers-table tbody tr');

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
