@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Fuel Trip Log</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                        <option value="{{ $vehicle->id }}" {{ $log->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->vehicle_code }} - {{ $vehicle->name }} ({{ $vehicle->department->department_code ?? 'No Dept' }})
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

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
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
@endsection
