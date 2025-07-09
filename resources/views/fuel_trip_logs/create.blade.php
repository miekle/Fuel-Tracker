@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Fuel Trip Log</h2>

    {{-- Show validation errors --}}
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

        {{-- Driver selection --}}
        <div class="mb-3">
            <label class="form-label">Driver</label>
            <select name="driver_id" class="form-select" required>
                <option value="">Select driver</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->driver_code }} - {{ $driver->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Vehicle selection --}}
        <div class="mb-3">
            <label class="form-label">Vehicle</label>
            <select name="vehicle_id" class="form-select" required>
                <option value="">Select vehicle</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_code }} - {{ $vehicle->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Date and Time --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Date Fueled</label>
                <input type="date" name="date_fueled" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Time Departed</label>
                <input type="time" name="time_departed" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Time Returned</label>
                <input type="time" name="time_returned" class="form-control" required>
            </div>
        </div>

        {{-- Destination --}}
        <div class="mb-3">
            <label class="form-label">Place Visited</label>
            <input type="text" name="place_visited" class="form-control" required>
        </div>

        {{-- Fuel Details --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Liters</label>
                <input type="number" step="0.01" name="liters" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fuel Type</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="">Select fuel type</option>
                    <option value="diesel">Diesel</option>
                    <option value="gasoline">Gasoline</option>
                </select>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
