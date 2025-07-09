@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Vehicle</h2>
    <form action="{{ route('vehicles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Brand</label>
            <input type="text" name="brand" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Model</label>
            <input type="text" name="model" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Plate Number</label>
            <input type="text" name="plate_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">OR/CR</label>
            <input type="text" name="orcr" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                <option value="">Select department</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">
                        {{ $department->department_code }} - {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Add Vehicle</button>
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
