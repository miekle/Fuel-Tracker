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
                    <label class="form-label">Purchase Order</label>
                    <select name="purchase_order_id" class="form-select" required>
                        @foreach($purchaseOrders as $purchaseOrder)
                            <option value="{{ $purchaseOrder->id }}" {{ $log->purchase_order_id == $purchaseOrder->id ? 'selected' : '' }}>
                                {{ $purchaseOrder->purchase_order_number }}
                                - {{ \Carbon\Carbon::parse($purchaseOrder->purchase_order_date)->format('F d, Y') }}
                                (Remaining: {{ $purchaseOrder->remaining_liters }} L)
                            </option>
                        @endforeach
                    </select>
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
                            @php $under = $vehicle->is_under_repair; @endphp
                            <option value="{{ $vehicle->id }}" {{ $log->vehicle_id == $vehicle->id ? 'selected' : '' }} {{ $under && $log->vehicle_id != $vehicle->id ? 'disabled' : '' }}>
                                {{ $vehicle->vehicle_code }} - {{ $vehicle->name }} ({{ $vehicle->department->department_code ?? 'No Dept' }}){{ $under ? ' - Under Repair' : '' }}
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
                        <input type="number" name="liters" step="0.01" value="{{ $log->liters }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" step="0.01" value="{{ $log->amount }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fuel Type</label>
                        <select name="fuel_type" class="form-select" required>
                            <option value="diesel" {{ $log->fuel_type == 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="gasoline" {{ $log->fuel_type == 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                        </select>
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

    function updateDistance() {
        const start = parseInt(startInput.value, 10);
        const end = parseInt(endInput.value, 10);
        if (!isNaN(start) && !isNaN(end) && end >= start) {
            distanceDisplay.value = (end - start) + ' km';
        } else {
            distanceDisplay.value = '';
        }
    }

    updateDistance();
    startInput && startInput.addEventListener('input', updateDistance);
    endInput && endInput.addEventListener('input', updateDistance);
});
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
