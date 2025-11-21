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
        text-transform: none;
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
        <h2 class="page-title">Vehicles</h2>
        @role('accountant')
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Vehicle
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
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="search-input" class="form-control" placeholder="Search vehicles...">
            </div>
        </div>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle" id="vehicles-table">
            <thead>
                <tr>
                    <th>Vehicle Code</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Plate Number</th>
                    <th>OR Number</th>
                    <th>OR Date</th>
                    <th>CR Date</th>
                    <th>Serial #</th>
                    <th>Chassis #</th>
                    <th>Engine #</th>
                    <th>Insurance Policy</th>
                    <th>Insurance Date</th>
                    <th>Fuel Type</th>
                    <th>Vehicle Type</th>
                    <th>Repair Status</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                <tr>
                    <td class="fw-semibold">{{ $vehicle->vehicle_code }}</td>
                    <td>{{ $vehicle->brand }}</td>
                    <td>{{ $vehicle->model }}</td>
                    <td><span class="badge bg-secondary">{{ $vehicle->plate_number }}</span></td>
                    <td>{{ $vehicle->or_number }}</td>
                    <td>{{ $vehicle->or_date ? date('M d, Y', strtotime($vehicle->or_date)) : '-' }}</td>
                    <td>{{ $vehicle->cr_date ? date('M d, Y', strtotime($vehicle->cr_date)) : '-' }}</td>
                    <td>{{ $vehicle->serial_number }}</td>
                    <td>{{ $vehicle->chassis_number }}</td>
                    <td>{{ $vehicle->engine_number }}</td>
                    <td>{{ $vehicle->insurance_policy_number }}</td>
                    <td>{{ $vehicle->insurance_date ? date('M d, Y', strtotime($vehicle->insurance_date)) : '-' }}</td>
                    <td>{{ $vehicle->fuel_type_labels }}</td>
                    <td>{{ $vehicle->vehicle_type }}</td>
                    <td>
                        @php
                            $latestStatus = $vehicle->latestRepair->status ?? null;
                        @endphp
                        @if($latestStatus === 'under-repair')
                            <span class="badge bg-warning text-dark">Under Repair</span>
                        @elseif($latestStatus === 'unserviceable')
                            <span class="badge bg-danger">Unserviceable</span>
                        @else
                            <span class="badge bg-success">Available</span>
                        @endif
                    </td>
                    <td>
                        @if($vehicle->department)
                            <span class="fw-semibold">{{ $vehicle->department->department_code }}</span> 
                            - {{ $vehicle->department->name }}
                        @else
                            <span class="text-danger">No Department</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="15" class="text-center py-4 text-muted">
                        <i class="bi bi-truck-flatbed fs-3 d-block mb-2"></i>
                        No vehicles found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#vehicles-table tbody tr');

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
