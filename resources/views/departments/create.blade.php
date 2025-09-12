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
        <h2 class="page-title">Add Department</h2>
        <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">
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
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       placeholder="e.g. City Tourism Office" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department Head</label>
                <input type="text" name="department_head_name" class="form-control @error('department_head_name') is-invalid @enderror"
                       placeholder="Enter Department Head Name" value="{{ old('department_head_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Admin</label>
                <input type="text" name="admin_name" class="form-control @error('admin_name') is-invalid @enderror"
                       placeholder="Enter Admin Name" value="{{ old('admin_name') }}">
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Add Department
                </button>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
