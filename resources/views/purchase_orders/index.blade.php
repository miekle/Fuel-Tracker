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
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Purchase Orders</h2>

        @role('admin|staff')
        <a href="{{ route('purchase_orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Purchase Order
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
        <div class="card-body">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="search-input" class="form-control" placeholder="Search by any column...">
            </div>
        </div>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle" id="purchase-orders-table">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>PO Date</th>
                    <th>Supplier</th>
                    <th>Department</th>
                    <th>Visibility</th>
                    <th>Total Allocated Liters</th>
                    <th>Remaining Liters</th>
                    <th>Allocations</th>
                    <th>Purpose</th>
                    <th>Category</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchaseOrders as $po)
                <tr>
                    <td>{{ $po->purchase_order_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($po->purchase_order_date)->format('F d, Y') }}</td>
                    <td>{{ $po->supplier }}</td>
                    <td>{{ $po->department->department_code ?? '—' }}</td>
                    <td>
                        @if($po->shared_across_departments)
                            <span class="badge bg-success">CMO (All Depts)</span>
                        @else
                            <span class="badge bg-secondary">Department Only</span>
                        @endif
                    </td>
                    <td>{{ number_format($po->liters, 2) }} L</td>
                    <td>{{ number_format($po->remaining_liters_safe, 2) }} L</td>
                    <td class="text-start">
                        @if($po->allocations->isEmpty())
                            <em>No allocations</em>
                        @else
                            <ul class="mb-0 ps-3">
                                @foreach($po->allocations as $allocation)
                                    <li>
                                        {{ ucfirst($allocation->fuel_type) }}:
                                        {{ number_format($allocation->liters, 2) }} L total,
                                        {{ number_format($allocation->remaining_liters, 2) }} L left
                                        @ ₱{{ number_format($allocation->price_per_liter, 2) }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                    <td>{{ $po->purpose ?? '—' }}</td>
                    <td>{{ $po->category ?? '—' }}</td>
                    <td>{{ $po->remarks ?? '—' }}</td>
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
    const rows = document.querySelectorAll('#purchase-orders-table tbody tr');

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
