@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Departments</h2>
    @role('admin')
    <a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">Add Department</a>
    @endrole

    <table class="table table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th>Department Code</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departments as $department)
            <tr>
                <td>{{ $department->department_code }}</td>
                <td>{{ $department->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
