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
        <h2 class="page-title">Add Fuel Trip Log</h2>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-secondary">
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
        <form action="{{ route('fuel_trip_logs.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Trip Ticket Number</label>
                <input type="text" name="trip_ticket_number" value="{{ old('trip_ticket_number') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery Receipt Number</label>
                <input type="text" name="delivery_receipt_number" value="{{ old('delivery_receipt_number') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Purchase Order</label>
                <select name="purchase_order_id" class="form-select" required>
                    <option value="">-- Select Purchase Order --</option>
                    @foreach($purchaseOrders as $purchaseOrder)
                        <option value="{{ $purchaseOrder->id }}" {{ old('purchase_order_id') == $purchaseOrder->id ? 'selected' : '' }}>
                            {{ $purchaseOrder->purchase_order_number }}
                            - {{ \Carbon\Carbon::parse($purchaseOrder->purchase_order_date)->format('F d, Y') }}
                            (Remaining: {{ number_format($purchaseOrder->remaining_liters_safe, 2) }} L)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select" required>
                    <option value="">-- Select Vehicle --</option>
                    @foreach($vehicles as $vehicle)
                        @php $under = $vehicle->is_under_repair; @endphp
                        <option value="{{ $vehicle->id }}"
                                data-fuel-type="{{ $vehicle->fuel_type }}"
                                {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                {{ $under ? 'disabled' : '' }}>
                            {{ $vehicle->vehicle_code }} - {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->department->department_code ?? 'No Department' }}){{ $under ? ' - Under Repair' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Driver</label>
                <select name="driver_id" class="form-select" required>
                    <option value="">-- Select Driver --</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->driver_code }} - {{ $driver->name }} 
                            ({{ $driver->department->department_code ?? 'No Department' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date Fueled</label>
                    <input type="date" name="date_fueled" value="{{ old('date_fueled') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time Departed</label>
                    <input type="time" name="time_departed" value="{{ old('time_departed') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time Returned</label>
                    <input type="time" name="time_returned" value="{{ old('time_returned') }}" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Start Odometer</label>
                    <input type="number" name="start_odometer" value="{{ old('start_odometer') }}" class="form-control" min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Odometer</label>
                    <input type="number" name="end_odometer" value="{{ old('end_odometer') }}" class="form-control" min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Distance (km)</label>
                    <input type="text" id="distance_display" class="form-control" value="" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Place Visited</label>
                <input type="text" name="place_visited" value="{{ old('place_visited') }}" class="form-control" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Liters</label>
                    <input type="number" name="liters" step="0.01" value="{{ old('liters') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" step="0.01" value="{{ old('amount') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fuel Type</label>
                    <select id="fuel_type_display" class="form-select" disabled>
                        <option value="">Select fuel type</option>
                        <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="gasoline" {{ old('fuel_type') == 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                    </select>
                    <input type="hidden" name="fuel_type" id="fuel_type" value="{{ old('fuel_type') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" rows="2" class="form-control">{{ old('remarks') }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Submit
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.querySelector('input[name="start_odometer"]');
    const endInput = document.querySelector('input[name="end_odometer"]');
    const distanceDisplay = document.getElementById('distance_display');
    const vehicleSelect = document.querySelector('select[name="vehicle_id"]');
    const fuelTypeDisplay = document.getElementById('fuel_type_display');
    const fuelTypeHidden = document.getElementById('fuel_type');

    function updateDistance() {
        const start = parseInt(startInput.value, 10);
        const end = parseInt(endInput.value, 10);
        if (!isNaN(start) && !isNaN(end) && end >= start) {
            distanceDisplay.value = (end - start) + ' km';
        } else {
            distanceDisplay.value = '';
        }
    }

    function syncFuelType() {
        if (!vehicleSelect || !fuelTypeDisplay || !fuelTypeHidden) return;
        const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
        const fuelType = selectedOption ? selectedOption.getAttribute('data-fuel-type') : '';
        fuelTypeDisplay.value = fuelType || '';
        fuelTypeHidden.value = fuelType || '';
    }

    startInput && startInput.addEventListener('input', updateDistance);
    endInput && endInput.addEventListener('input', updateDistance);
    vehicleSelect && vehicleSelect.addEventListener('change', syncFuelType);

    syncFuelType();
});
</script>
@endsection
