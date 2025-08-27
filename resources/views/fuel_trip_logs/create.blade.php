@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Fuel Trip Log</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                <option value="">Select Purchase Order</option>
                @foreach($purchaseOrders as $purchaseOrder)
                    <option value="{{ $purchaseOrder->id }}" {{ old('purchase_order_id') == $purchaseOrder->id ? 'selected' : '' }}>
                        {{ $purchaseOrder->purchase_order_number }} - {{ \Carbon\Carbon::parse($purchaseOrder->purchase_order_date)->format('F d, Y') }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label class="form-label">Driver</label>
            <select name="driver_id" class="form-select" required>
                <option value="">Select driver</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                        {{ $driver->driver_code }} - {{ $driver->name }} - {{ $driver->department->department_code ?? 'No Department' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Vehicle</label>
            <select name="vehicle_id" class="form-select" required>
                <option value="">Select vehicle</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->vehicle_code }} - {{ $vehicle->name }} ({{ $vehicle->department->department_code ?? 'No Department' }})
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
                <select name="fuel_type" class="form-select" required>
                    <option value="">Select fuel type</option>
                    <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="gasoline" {{ old('fuel_type') == 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
