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
    <h2 class="page-title">Add Purchase Order</h2>

    <div class="card shadow-sm p-4">
        <form action="{{ route('purchase_orders.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">P.O. Number</label>
                <input type="text" name="purchase_order_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">P.O. Date</label>
                <input type="date" name="purchase_order_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <input type="text" name="supplier" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Liters</label>
                <input type="number" step="0.01" name="liters" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fuel Type</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="Gasoline">Gasoline</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Premix">Premix</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Price per Liter</label>
                <input type="number" step="0.01" name="price_per_liter" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Purpose</label>
                <textarea name="purpose" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="2"></textarea>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Add Purchase Order
                </button>
                <a href="{{ route('purchase_orders.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
