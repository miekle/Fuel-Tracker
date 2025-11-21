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
        <h2 class="page-title">Edit Fuel Trip Log</h2>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4">
        <form action="{{ route('fuel_trip_logs.update', $log->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Trip Ticket #</label>
                <input type="text" value="{{ $log->trip_ticket_number }}" class="form-control" disabled>
            </div>

            @if(Auth::user()->hasRole('accountant'))
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ $log->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $log->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ $log->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="3">{{ $log->remarks }}</textarea>
                </div>
            @elseif(Auth::user()->hasRole('staff') && $log->status == 'pending')
                <div class="mb-3">
                    <label class="form-label">Purchase Order Allocation</label>
                    <select name="purchase_order_allocation_id" class="form-select" id="purchase_order_allocation_id" required>
                        <option value="">-- Select Purchase Order Allocation --</option>
                        @foreach($purchaseOrderAllocations as $allocation)
                            <option
                                value="{{ $allocation->id }}"
                                data-price-per-liter="{{ $allocation->price_per_liter }}"
                                data-fuel-type="{{ strtolower($allocation->fuel_type) }}"
                                data-remaining-liters="{{ $allocation->remaining_liters }}"
                                data-po-number="{{ $allocation->purchaseOrder->purchase_order_number }}"
                                data-po-department="{{ $allocation->purchaseOrder->department->department_code ?? 'N/A' }}"
                                {{ (old('purchase_order_allocation_id', $log->purchase_order_allocation_id) == $allocation->id) ? 'selected' : '' }}
                            >
                                PO #{{ $allocation->purchaseOrder->purchase_order_number }}
                                - {{ ucfirst($allocation->fuel_type) }}
                                | Remaining: {{ number_format($allocation->remaining_liters, 2) }} L
                                | ₱{{ number_format($allocation->price_per_liter, 2) }}/L
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text" id="po-remaining-hint"></div>
                    <div class="form-text text-danger d-none" id="po-fuel-warning">
                        Selected vehicle fuel type does not match this purchase order allocation.
                    </div>
                    @error('purchase_order_allocation_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    @if($purchaseOrderAllocations->isEmpty())
                        <div class="alert alert-warning mt-2">
                            No available purchase orders for your department at the moment.
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Driver</label>
                    <select name="driver_id" class="form-select" required>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ $log->driver_id == $driver->id ? 'selected' : '' }}>
                                {{ $driver->driver_code }} - {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Vehicle</label>
                    <select name="vehicle_id" class="form-select" required>
                        @foreach($vehicles as $vehicle)
                            @php
                                $under = $vehicle->is_under_repair;
                                $fuelList = $vehicle->fuelTypes->pluck('fuel_type')->map(fn($type) => strtolower($type))->implode(',');
                            @endphp
                            <option value="{{ $vehicle->id }}"
                                    data-fuel-types="{{ $fuelList }}"
                                    {{ $log->vehicle_id == $vehicle->id ? 'selected' : '' }}
                                    {{ $under && $log->vehicle_id != $vehicle->id ? 'disabled' : '' }}>
                                {{ $vehicle->vehicle_code }} - {{ $vehicle->name }}
                                ({{ $vehicle->department->department_code ?? 'No Dept' }})
                                [Fuel: {{ $vehicle->fuel_type_labels }}]{{ $under ? ' - Under Repair' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Date Fueled</label>
                        <input type="date" name="date_fueled" value="{{ $log->date_fueled }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Time Departed</label>
                        <input type="time" name="time_departed" value="{{ \Carbon\Carbon::parse($log->time_departed)->format('H:i') }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Time Returned</label>
                        <input type="time" name="time_returned" value="{{ \Carbon\Carbon::parse($log->time_returned)->format('H:i') }}" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Start Odometer</label>
                        <input type="number" name="start_odometer" value="{{ $log->start_odometer }}" class="form-control" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Odometer</label>
                        <input type="number" name="end_odometer" value="{{ $log->end_odometer }}" class="form-control" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Distance (km)</label>
                        <input type="text" id="distance_display" class="form-control" value="" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Place Visited</label>
                    <input type="text" name="place_visited" value="{{ $log->place_visited }}" class="form-control" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Liters</label>
                        <input type="number" name="liters" id="liters-input" step="0.01" value="{{ $log->liters }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" id="amount-input" step="0.01" value="{{ $log->amount }}" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fuel Type</label>
                        <select id="fuel_type_display" class="form-select" disabled>
                            <option value="">Select fuel type</option>
                        </select>
                        <input type="hidden" name="fuel_type" id="fuel_type" value="{{ strtolower($log->fuel_type) }}">
                        @error('fuel_type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @else
                <div class="alert alert-info">This log is no longer editable.</div>
            @endif

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                @if(Auth::user()->hasRole('accountant') || (Auth::user()->hasRole('staff') && $log->status == 'pending'))
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.querySelector('input[name="start_odometer"]');
    const endInput = document.querySelector('input[name="end_odometer"]');
    const distanceDisplay = document.getElementById('distance_display');
    const vehicleSelect = document.querySelector('select[name="vehicle_id"]');
    const fuelTypeDisplay = document.getElementById('fuel_type_display');
    const fuelTypeHidden = document.getElementById('fuel_type');
    const purchaseOrderSelect = document.getElementById('purchase_order_allocation_id');
    const litersInput = document.getElementById('liters-input');
    const amountInput = document.getElementById('amount-input');
    const poHint = document.getElementById('po-remaining-hint');
    const poWarning = document.getElementById('po-fuel-warning');

    function updateDistance() {
        const start = parseInt(startInput?.value ?? '', 10);
        const end = parseInt(endInput?.value ?? '', 10);
        if (!isNaN(start) && !isNaN(end) && end >= start) {
            distanceDisplay.value = (end - start) + ' km';
        } else {
            distanceDisplay.value = '';
        }
    }

    function setFuelType(type) {
        const normalized = (type || '').toLowerCase();
        if (fuelTypeDisplay) {
            fuelTypeDisplay.value = normalized || '';
        }
        if (fuelTypeHidden) {
            fuelTypeHidden.value = normalized;
        }
    }

    function buildFuelTypeOptions(types) {
        if (!fuelTypeDisplay) return;
        const uniqueTypes = [...new Set((types || []).filter(Boolean).map(type => type.toLowerCase()))];

        fuelTypeDisplay.innerHTML = '';
        const createOption = (value, label) => {
            const opt = document.createElement('option');
            opt.value = value;
            opt.textContent = label;
            return opt;
        };

        if (uniqueTypes.length === 0) {
            fuelTypeDisplay.appendChild(createOption('', 'No fuel types'));
            fuelTypeDisplay.disabled = true;
            setFuelType('');
            return;
        }

        uniqueTypes.forEach(type => {
            fuelTypeDisplay.appendChild(createOption(type, type.charAt(0).toUpperCase() + type.slice(1)));
        });

        if (uniqueTypes.length === 1) {
            fuelTypeDisplay.disabled = true;
            setFuelType(uniqueTypes[0]);
        } else {
            fuelTypeDisplay.disabled = false;
            const current = fuelTypeHidden.value && uniqueTypes.includes(fuelTypeHidden.value)
                ? fuelTypeHidden.value
                : uniqueTypes[0];
            fuelTypeDisplay.value = current;
            setFuelType(current);
        }
    }

    function syncFuelType() {
        if (!vehicleSelect || !fuelTypeDisplay || !fuelTypeHidden) return;
        const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const rawTypes = (selectedOption.getAttribute('data-fuel-types') || '')
                .split(',')
                .map(type => type.trim())
                .filter(Boolean);
            buildFuelTypeOptions(rawTypes);
        } else {
            buildFuelTypeOptions([]);
        }
        updatePurchaseOrderDetails();
    }

    fuelTypeDisplay && fuelTypeDisplay.addEventListener('change', function () {
        setFuelType(this.value);
        updatePurchaseOrderDetails();
    });

    function updatePurchaseOrderDetails() {
        if (!purchaseOrderSelect) return;
        const option = purchaseOrderSelect.options[purchaseOrderSelect.selectedIndex];
        if (!option || !option.value) {
            poHint.innerText = '';
            poWarning.classList.add('d-none');
            purchaseOrderSelect.setCustomValidity('');
            updateAmount();
            return;
        }

        const price = parseFloat(option.dataset.pricePerLiter ?? 0);
        const remaining = option.dataset.remainingLiters ?? '';
        const dept = option.dataset.poDepartment ?? '';
        const poNumber = option.dataset.poNumber ?? '';
        poHint.innerText = `PO ${poNumber} (${dept}) • Remaining: ${remaining} L • ₱${price.toFixed(2)}/L`;

        const poFuelType = (option.dataset.fuelType ?? '').toLowerCase();
        const vehicleFuel = (fuelTypeHidden ? fuelTypeHidden.value : '').toLowerCase();
        if (poFuelType && vehicleFuel && poFuelType !== vehicleFuel) {
            poWarning.classList.remove('d-none');
            purchaseOrderSelect.setCustomValidity('Fuel type mismatch');
        } else {
            poWarning.classList.add('d-none');
            purchaseOrderSelect.setCustomValidity('');
        }
        updateAmount();
    }

    function updateAmount() {
        if (!amountInput || !litersInput || !purchaseOrderSelect) return;
        const liters = parseFloat(litersInput.value || 0);
        const option = purchaseOrderSelect.options[purchaseOrderSelect.selectedIndex];
        const price = option ? parseFloat(option.dataset.pricePerLiter || 0) : 0;
        if (liters > 0 && price > 0) {
            amountInput.value = (liters * price).toFixed(2);
        } else {
            amountInput.value = '';
        }
    }

    updateDistance();
    syncFuelType();
    updatePurchaseOrderDetails();

    startInput && startInput.addEventListener('input', updateDistance);
    endInput && endInput.addEventListener('input', updateDistance);
    vehicleSelect && vehicleSelect.addEventListener('change', syncFuelType);
    purchaseOrderSelect && purchaseOrderSelect.addEventListener('change', updatePurchaseOrderDetails);
    litersInput && litersInput.addEventListener('input', updateAmount);
});
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
