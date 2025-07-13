@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Driver</h2>
    <form action="{{ route('drivers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date Employed</label>
            <input type="date" name="employment_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            @role('staff')
                <input type="text" class="form-control" value="{{ auth()->user()->department->department_code }} - {{ auth()->user()->department->name }}" disabled>
                <input type="hidden" name="department_id" value="{{ auth()->user()->assigned_department_id }}">
            @else
                <select name="department_id" class="form-select" required>
                    <option value="">Select department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->department_code }} - {{ $department->name }}</option>
                    @endforeach
                </select>
            @endrole
        </div>
        <button type="submit" class="btn btn-primary">Add Driver</button>
        <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
