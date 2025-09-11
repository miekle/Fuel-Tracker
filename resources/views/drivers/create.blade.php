@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        min-height: 100vh;
        background-attachment: fixed;
    }
    .page-title {
        font-weight: 700;
        font-size: 1.6rem;
        color: #333;
    }
    .card {
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border: none;
        background: #fff;
    }
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }
    .form-control, .form-select {
        border-radius: 8px;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Add Driver</h2>
        <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4">
        <form action="{{ route('drivers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Driver Code</label>
                <input type="text" name="driver_code" class="form-control" value="{{ old('driver_code') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Employee Number</label>
                <input type="text" name="employee_number" class="form-control" value="{{ old('employee_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">License Number</label>
                <input type="text" name="license_number" class="form-control" value="{{ old('license_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Date Employed</label>
                <input type="date" name="employment_date" class="form-control" value="{{ old('employment_date') }}" required>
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
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->department_code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                @endrole
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Save Driver
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
