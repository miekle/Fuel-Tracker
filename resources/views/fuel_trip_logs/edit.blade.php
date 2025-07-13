@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Update Fuel Trip Log Status</h2>

    <form action="{{ route('fuel_trip_logs.updateStatus', $log->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Trip Ticket Number --}}
        <div class="mb-3">
            <label class="form-label">Trip Ticket Number</label>
            <input type="text" class="form-control" value="{{ $log->trip_ticket_number }}" disabled>
        </div>

        {{-- Vehicle and Driver --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Vehicle</label>
                <input type="text" class="form-control" value="{{ $log->vehicle?->vehicle_code }} - {{ $log->vehicle?->name }}" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Driver</label>
                <input type="text" class="form-control" value="{{ $log->driver?->driver_code }} - {{ $log->driver?->name }}" disabled>
            </div>
        </div>

        {{-- Date and Time --}}
        <div class="row mb-3">
            <div class="col-md-6">  
                <label class="form-label">Date</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($log->date_fueled)->format('F d, Y') }}" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Time From</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($log->time_departed)->format('h:i A') }}" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Time To</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($log->time_returned)->format('h:i A') }}" disabled>
            </div>
        </div>

        {{-- Destination --}}
        <div class="mb-3">
            <label class="form-label">Destination</label>
            <input type="text" class="form-control" value="{{ $log->place_visited }}" disabled>
        </div>

        {{-- Liters and Cost --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Liters</label>
                <input type="text" class="form-control" value="{{ number_format($log->liters, 2) }}" disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label">Cost</label>
                <input type="text" class="form-control" value="₱{{ number_format($log->amount, 2) }}" disabled>
            </div>
        </div>

        {{-- Fuel Type --}}
        <div class="mb-4">
            <label class="form-label">Fuel Type</label>
            <input type="text" class="form-control" value="{{ ucfirst($log->fuel_type) }}" disabled>
        </div>

        {{-- Status Update --}}
        <div class="mb-4">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="pending" {{ $log->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $log->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="cancelled" {{ $log->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        {{-- Buttons --}}
        <button type="submit" class="btn btn-success">Update Status</button>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection