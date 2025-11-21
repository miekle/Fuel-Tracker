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
        <h2 class="page-title">Add Vehicle</h2>
        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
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
        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Brand</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Model</label>
                <input type="text" name="model" class="form-control" value="{{ old('model') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Plate Number</label>
                <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">OR Number</label>
                <input type="text" name="or_number" class="form-control" value="{{ old('or_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">OR Date</label>
                <input type="date" name="or_date" class="form-control" value="{{ old('or_date') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">CR Date</label>
                <input type="date" name="cr_date" class="form-control" value="{{ old('cr_date') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Serial Number</label>
                <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Chassis Number</label>
                <input type="text" name="chassis_number" class="form-control" value="{{ old('chassis_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Engine Number</label>
                <input type="text" name="engine_number" class="form-control" value="{{ old('engine_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Insurance Policy Number</label>
                <input type="text" name="insurance_policy_number" class="form-control" value="{{ old('insurance_policy_number') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Insurance Date</label>
                <input type="date" name="insurance_date" class="form-control" value="{{ old('insurance_date') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fuel Types</label>
                <div class="form-text mb-2">Select up to two fuel types per vehicle.</div>
                @php
                    $selectedFuelTypes = collect(old('fuel_types', []))->map(fn ($type) => strtolower($type));
                @endphp
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fuel_types[]" id="fuel_diesel" value="diesel" {{ $selectedFuelTypes->contains('diesel') ? 'checked' : '' }}>
                    <label class="form-check-label" for="fuel_diesel">Diesel</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="fuel_types[]" id="fuel_gasoline" value="gasoline" {{ $selectedFuelTypes->contains('gasoline') ? 'checked' : '' }}>
                    <label class="form-check-label" for="fuel_gasoline">Gasoline</label>
                </div>
                @error('fuel_types')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                @error('fuel_types.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Vehicle Type</label>
                <input type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type') }}" placeholder="e.g., Ambulance, SUV, Van" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department</label>
                @role('staff')
                    <input type="text" class="form-control" value="{{ auth()->user()->department->department_code }} - {{ auth()->user()->department->name }}" disabled>
                    <input type="hidden" name="department_id" value="{{ auth()->user()->assigned_department_id }}">
                @else
                    <select name="department_id" class="form-select">
                        <option value="" {{ old('department_id') === null ? 'selected' : '' }}>None</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->department_code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                @endrole
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Add Vehicle
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
