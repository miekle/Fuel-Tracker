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
        <h2 class="page-title">Edit Purchase Order</h2>
        <a href="{{ route('purchase_orders.index') }}" class="btn btn-outline-secondary">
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
        <form action="{{ route('purchase_orders.update', ['purchaseOrder' => $purchaseOrder->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">P.O. Number</label>
                <input type="text" name="purchase_order_number" class="form-control" value="{{ old('purchase_order_number', $purchaseOrder->purchase_order_number) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">P.O. Date</label>
                <input type="date" name="purchase_order_date" class="form-control" value="{{ old('purchase_order_date', $purchaseOrder->purchase_order_date->format('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Supplier</label>
                <input type="text" name="supplier" class="form-control" value="{{ old('supplier', $purchaseOrder->supplier) }}" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select" required>
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $purchaseOrder->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->department_code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="shared_across_departments" value="1" id="sharedCheckbox"
                               {{ old('shared_across_departments', $purchaseOrder->shared_across_departments) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sharedCheckbox">
                            Shared across departments (CMO)
                        </label>
                    </div>
                </div>
            </div>

            <hr>
            <h5 class="mb-3">Fuel Allocations</h5>

            <div id="allocations-wrapper" class="d-flex flex-column gap-3">
                @php
                    $oldFuelTypes = old('allocation_fuel_type');
                    $oldLiters = old('allocation_liters');
                    $oldPrices = old('allocation_price_per_liter');
                    $oldIds = old('allocation_id');
                    $allocations = $oldFuelTypes
                        ? collect($oldFuelTypes)->map(function ($type, $index) use ($oldLiters, $oldPrices, $oldIds) {
                            return [
                                'id' => $oldIds[$index] ?? null,
                                'fuel_type' => $type,
                                'liters' => $oldLiters[$index] ?? '',
                                'price_per_liter' => $oldPrices[$index] ?? '',
                            ];
                        })
                        : $purchaseOrder->allocations;
                @endphp

                @foreach($allocations as $allocation)
                <div class="row g-3 allocation-row align-items-end">
                    <input type="hidden" name="allocation_id[]" value="{{ is_array($allocation) ? $allocation['id'] : $allocation->id }}">
                    <div class="col-md-4">
                        <label class="form-label">Fuel Type</label>
                        <select name="allocation_fuel_type[]" class="form-select" required>
                            @php
                                $selectedType = is_array($allocation) ? $allocation['fuel_type'] : $allocation->fuel_type;
                                $selectedType = strtolower($selectedType);
                            @endphp
                            <option value="diesel" {{ $selectedType === 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="gasoline" {{ $selectedType === 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Liters</label>
                        <input type="number" step="0.01" name="allocation_liters[]" class="form-control"
                               value="{{ is_array($allocation) ? $allocation['liters'] : $allocation->liters }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price per Liter (₱)</label>
                        <input type="number" step="0.01" name="allocation_price_per_liter[]" class="form-control"
                               value="{{ is_array($allocation) ? $allocation['price_per_liter'] : $allocation->price_per_liter }}" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-allocation">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-3">
                <button type="button" class="btn btn-outline-primary" id="add-allocation">
                    <i class="bi bi-plus-circle"></i> Add Fuel Allocation
                </button>
            </div>

            <div class="alert alert-info mt-3">
                <ul class="mb-0">
                    <li>Removing an allocation that already has fuel trip logs is not allowed.</li>
                    <li>Liters cannot be lower than the amount already consumed for that allocation.</li>
                </ul>
            </div>

            <div class="mb-3">
                <label class="form-label">Purpose</label>
                <textarea name="purpose" class="form-control" rows="2">{{ old('purpose', $purchaseOrder->purpose) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $purchaseOrder->category) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $purchaseOrder->remarks) }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('purchase_orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update Purchase Order
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('allocations-wrapper');
    const addBtn = document.getElementById('add-allocation');

    addBtn.addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-3 allocation-row align-items-end';
        row.innerHTML = `
            <input type="hidden" name="allocation_id[]" value="">
            <div class="col-md-4">
                <label class="form-label">Fuel Type</label>
                <select name="allocation_fuel_type[]" class="form-select" required>
                    <option value="diesel">Diesel</option>
                    <option value="gasoline">Gasoline</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Liters</label>
                <input type="number" step="0.01" name="allocation_liters[]" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Price per Liter (₱)</label>
                <input type="number" step="0.01" name="allocation_price_per_liter[]" class="form-control" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger w-100 remove-allocation">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        wrapper.appendChild(row);
        attachRemoveHandler(row.querySelector('.remove-allocation'));
    });

    function attachRemoveHandler(button) {
        button.addEventListener('click', function () {
            const rows = wrapper.querySelectorAll('.allocation-row');
            if (rows.length === 1) {
                return;
            }
            button.closest('.allocation-row').remove();
        });
    }

    wrapper.querySelectorAll('.remove-allocation').forEach(btn => attachRemoveHandler(btn));
});
</script>
@endsection

