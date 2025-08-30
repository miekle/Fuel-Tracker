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
        margin-bottom: 1.5rem;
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
</style>

<div class="container">
    <h2 class="page-title">Edit Department</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Department Code</label>
                <input type="text" class="form-control" value="{{ $department->department_code }}" disabled>
                <small class="text-muted">This code is auto-generated and cannot be changed.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department Head</label>
                <select name="department_head_id" class="form-select">
                    <option value="">— Select Head —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $department->department_head_id == $user->id ? 'selected' : '' }}>
                            {{ $user->first_name }} {{ $user->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Admin</label>
                <select name="admin_id" class="form-select">
                    <option value="">— Select Admin —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $department->admin_id == $user->id ? 'selected' : '' }}>
                            {{ $user->first_name }} {{ $user->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> Update Department
                </button>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
