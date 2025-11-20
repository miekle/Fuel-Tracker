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
        <h2 class="page-title">Edit Motorpool Repair</h2>
        <a href="{{ route('motorpool_repairs.index') }}" class="btn btn-outline-secondary">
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
        <form action="{{ route('motorpool_repairs.update', $motorpoolRepair->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Vehicle -->
            <div class="mb-3">
                <label for="vehicle_id" class="form-label">Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                    <option value="">-- Select Vehicle --</option>
                    @foreach($vehicles as $vehicle)
                        @php $under = $vehicle->is_under_repair; @endphp
                        <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id', $motorpoolRepair->vehicle_id) == $vehicle->id ? 'selected' : '' }}
                                {{ $under && old('vehicle_id', $motorpoolRepair->vehicle_id) != $vehicle->id ? 'disabled' : '' }}>
                            {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->plate_number }})
                            {{ $under ? '[Under Repair]' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Action Taken -->
            <div class="mb-3">
                <label for="action_taken" class="form-label">Action Taken</label>
                <textarea name="action_taken" id="action_taken" rows="3" class="form-control" required>{{ old('action_taken', $motorpoolRepair->action_taken) }}</textarea>
                @error('action_taken')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="under-repair" {{ old('status', $motorpoolRepair->status) === 'under-repair' ? 'selected' : '' }}>Under Repair</option>
                    <option value="released" {{ old('status', $motorpoolRepair->status) === 'released' ? 'selected' : '' }}>Released</option>
                    <option value="unserviceable" {{ old('status', $motorpoolRepair->status) === 'unserviceable' ? 'selected' : '' }}>Unserviceable</option>
                </select>
                @error('status')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Date Received -->
            <div class="mb-3">
                <label for="date_received" class="form-label">Date Received</label>
                <input type="datetime-local" name="date_received" id="date_received" class="form-control" 
                       value="{{ old('date_received', $motorpoolRepair->date_received->format('Y-m-d\TH:i')) }}" required>
                @error('date_received')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Estimated Completion -->
            <div class="mb-3">
                <label for="estimated_completion_date" class="form-label">Estimated Completion Date</label>
                <input type="date" name="estimated_completion_date" id="estimated_completion_date" class="form-control" 
                       value="{{ old('estimated_completion_date', $motorpoolRepair->estimated_completion_date?->format('Y-m-d')) }}" min="">
                @error('estimated_completion_date')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Date of Release -->
            <div class="mb-3">
                <label for="date_of_release" class="form-label">Date of Release</label>
                <input type="datetime-local" name="date_of_release" id="date_of_release" class="form-control" 
                       value="{{ old('date_of_release', $motorpoolRepair->date_of_release?->format('Y-m-d\TH:i')) }}">
                @error('date_of_release')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('motorpool_repairs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update Repair
                </button>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateReceivedInput = document.getElementById('date_received');
    const estimatedCompletionInput = document.getElementById('estimated_completion_date');
    const dateOfReleaseInput = document.getElementById('date_of_release');

    // Function to update min date for estimated completion and date of release
    function updateMinDates() {
        const dateReceived = dateReceivedInput.value;
        if (dateReceived) {
            // Extract just the date part from datetime-local for the date input
            const dateOnly = dateReceived.split('T')[0];
            estimatedCompletionInput.min = dateOnly;
            
            // For date of release, use the full datetime-local format
            dateOfReleaseInput.min = dateReceived;
        }
    }

    // Update min dates when date received changes
    dateReceivedInput.addEventListener('change', updateMinDates);

    // Set initial min dates
    updateMinDates();
});
</script>
@endsection

