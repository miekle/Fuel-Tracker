@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        min-height: 100vh;
        background-attachment: fixed;
    }
    th, td {
        text-align: center;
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
    .search-wrapper {
        position: relative;
        width: 100%;
        max-width: 320px;
    }
    .search-wrapper input {
        padding-left: 2.2rem;
        border-radius: 8px;
    }
    .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #6c757d;
    }
    .table {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .table thead {
        background: #f1f3f5;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(13,110,253,0.06);
        transition: background 0.2s ease;
    }
    .badge {
        border-radius: 20px;
        font-size: 0.75rem;
        padding: 0.4em 0.7em;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Motorpool Repairs</h2>

        @role('staff')
        <a href="{{ route('motorpool_repairs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Repair
        </a>
        @endrole
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅ Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <!-- Search -->
            <div class="search-wrapper mb-2 mb-md-0">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="search-input" class="form-control" placeholder="Search repairs...">
            </div>
        </div>
    </div>

    <!-- Repairs Table -->
    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle" id="repairs-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vehicle</th>
                    <th>Driver</th>
                    <th>Issue</th>
                    <th>Status</th>
                    <th>Reported At</th>
                    <th>Completed At</th>
                    <th>Recorded By</th>
                    @role('staff|admin')<th>Action</th>@endrole
                </tr>
            </thead>
            <tbody>
                @foreach($repairs as $repair)
                <tr>
                    <td>{{ $repair->id }}</td>
                    <td>{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }} ({{ $repair->vehicle->plate_number }})</td>
                    <td>{{ $repair->driver->name ?? 'N/A' }}</td>
                    <td>{{ $repair->issue_description }}</td>
                    <td>
                        <span class="badge bg-{{ 
                            $repair->status === 'completed' ? 'success' : (
                            $repair->status === 'in-progress' ? 'warning' : 'secondary') 
                        }}">
                            {{ ucfirst($repair->status) }}
                        </span>
                    </td>
                    <td>{{ $repair->reported_at ? \Carbon\Carbon::parse($repair->reported_at)->format('M d, Y') : 'N/A' }}</td>
                    <td>{{ $repair->completed_at ? \Carbon\Carbon::parse($repair->completed_at)->format('M d, Y') : 'N/A' }}</td>
                    <td>{{ $repair->recorder->first_name ?? '' }} {{ $repair->recorder->last_name ?? '' }}</td>

                    @role('staff|admin')
                    <td>
                        <a href="{{ route('motorpool_repairs.edit', $repair->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </td>
                    @endrole
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#repairs-table tbody tr');

    // Search filter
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
