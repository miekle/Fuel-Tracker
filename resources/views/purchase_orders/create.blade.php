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
        <h2 class="page-title">Add Purchase Order</h2>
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
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" required>
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->department_code }} - {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                <div class="form-text">Selecting CMO automatically shares the PO with all departments.</div>
            </div>

            <hr>
            <h5 class="mb-3">Fuel Allocations</h5>

            <div id="allocations-wrapper" class="d-flex flex-column gap-3">
                @php
                    $fuelTypes = old('allocation_fuel_type', ['diesel']);
                    $liters = old('allocation_liters', ['']);
                    $prices = old('allocation_price_per_liter', ['']);
                @endphp

                @foreach($fuelTypes as $index => $fuelType)
                <div class="row g-3 allocation-row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Fuel Type</label>
                        <select name="allocation_fuel_type[]" class="form-select" required>
                            <option value="diesel" {{ $fuelType === 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="gasoline" {{ $fuelType === 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Liters</label>
                        <input type="number" step="0.01" name="allocation_liters[]" class="form-control" value="{{ $liters[$index] ?? '' }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price per Liter (₱)</label>
                        <input type="number" step="0.01" name="allocation_price_per_liter[]" class="form-control" value="{{ $prices[$index] ?? '' }}" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-allocation" {{ $loop->first ? 'disabled' : '' }}>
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

            @error('allocation_fuel_type.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            @error('allocation_liters.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            @error('allocation_price_per_liter.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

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

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('purchase_orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Save Purchase Order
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

    const fuelOptions = ['diesel', 'gasoline'];

    function currentFuelTypes() {
        return Array.from(wrapper.querySelectorAll('select[name="allocation_fuel_type[]"]'))
            .map(select => select.value.toLowerCase());
    }

    function refreshAddButtonState() {
        const chosen = currentFuelTypes();
        const remaining = fuelOptions.filter(ft => !chosen.includes(ft));
        addBtn.disabled = remaining.length === 0;
    }

    function attachSelectHandler(select) {
        select.addEventListener('change', function () {
            const chosen = currentFuelTypes();
            const counts = chosen.reduce((acc, type) => {
                acc[type] = (acc[type] || 0) + 1;
                return acc;
            }, {});

            if (counts[this.value.toLowerCase()] > 1) {
                alert(`You can only have one ${this.value} allocation per PO.`);
                const fallback = fuelOptions.find(ft => !chosen.includes(ft) || ft === this.value.toLowerCase());
                this.value = fallback ? fallback : '';
            }

            refreshAddButtonState();
        });
    }

    function attachRemoveHandler(button) {
        button.addEventListener('click', function () {
            const rows = wrapper.querySelectorAll('.allocation-row');
            if (rows.length === 1) {
                return;
            }
            button.closest('.allocation-row').remove();
            refreshAddButtonState();
        });
    }

    addBtn.addEventListener('click', function () {
        const chosen = currentFuelTypes();
        const remaining = fuelOptions.filter(ft => !chosen.includes(ft));
        if (remaining.length === 0) {
            alert('Only one Diesel and one Gasoline allocation are allowed.');
            return;
        }

        const row = document.createElement('div');
        row.className = 'row g-3 allocation-row align-items-end';
        row.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Fuel Type</label>
                <select name="allocation_fuel_type[]" class="form-select" required>
                    ${fuelOptions.map(option => `<option value="${option}">${option.charAt(0).toUpperCase() + option.slice(1)}</option>`).join('')}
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

        const select = row.querySelector('select[name="allocation_fuel_type[]"]');
        select.value = remaining[0];
        attachSelectHandler(select);
        attachRemoveHandler(row.querySelector('.remove-allocation'));
        refreshAddButtonState();
    });

    wrapper.querySelectorAll('select[name="allocation_fuel_type[]"]').forEach(attachSelectHandler);
    wrapper.querySelectorAll('.remove-allocation').forEach(btn => attachRemoveHandler(btn));
    refreshAddButtonState();
});
</script>
@endsection
