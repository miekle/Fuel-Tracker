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
        <h2 class="page-title">Add Motorpool Repair</h2>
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
        <form action="{{ route('motorpool_repairs.store') }}" method="POST">
            @csrf

            <!-- Vehicle -->
            <div class="mb-3">
                <label for="vehicle_id" class="form-label">Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                    <option value="">-- Select Vehicle --</option>
                    @foreach($vehicles as $vehicle)
                        @php $under = $vehicle->is_under_repair; @endphp
                        <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                {{ $under ? 'disabled' : '' }}>
                            {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->plate_number }})
                            {{ $under ? '[Under Repair]' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Inspection Findings -->
            <div class="mb-3">
                <label for="inspection_findings" class="form-label">Inspection Findings</label>
                <textarea name="inspection_findings" id="inspection_findings" rows="3" class="form-control" required>{{ old('inspection_findings') }}</textarea>
                @error('inspection_findings')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Recommended Action / Action Taken -->
            <div class="mb-3">
                <label for="recommended_action" class="form-label" id="recommended-label">Recommended Action</label>
                <textarea name="recommended_action" id="recommended_action" rows="3" class="form-control" required>{{ old('recommended_action') }}</textarea>
                @error('recommended_action')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Date Received -->
            <div class="mb-3">
                <label for="date_received" class="form-label">Date Received</label>
                <input type="datetime-local" name="date_received" id="date_received" class="form-control" 
                       value="{{ old('date_received', now()->format('Y-m-d\TH:i')) }}" required>
                @error('date_received')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Quick completion toggle -->
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="already_completed" name="already_completed" value="1" {{ old('already_completed') ? 'checked' : '' }}>
                <label class="form-check-label" for="already_completed">
                    Repair already completed?
                </label>
            </div>

            <div id="completion-fields" class="{{ old('already_completed') ? '' : 'd-none' }}">
                <!-- Date of Release -->
                <div class="mb-3">
                    <label for="date_of_release" class="form-label">Date of Release</label>
                    <input type="datetime-local" name="date_of_release" id="date_of_release" class="form-control"
                           value="{{ old('date_of_release') }}">
                    @error('date_of_release')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Estimated Completion -->
            <div class="mb-3" id="estimated-wrapper">
                <label for="estimated_completion_date" class="form-label">Estimated Completion Date</label>
                <input type="date" name="estimated_completion_date" id="estimated_completion_date" class="form-control" 
                       value="{{ old('estimated_completion_date') }}" min="">
                @error('estimated_completion_date')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('motorpool_repairs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Save Repair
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
    const alreadyCompletedToggle = document.getElementById('already_completed');
    const completionFields = document.getElementById('completion-fields');
    const estimatedWrapper = document.getElementById('estimated-wrapper');
    const dateOfReleaseInput = document.getElementById('date_of_release');
    const recommendedLabel = document.getElementById('recommended-label');
    const recommendedTextarea = document.getElementById('recommended_action');

    // Function to update min date for estimated completion
    function updateMinDate() {
        const dateReceived = dateReceivedInput.value;
        if (dateReceived) {
            // Extract just the date part from datetime-local for the date input
            const dateOnly = dateReceived.split('T')[0];
            estimatedCompletionInput.min = dateOnly;
        }
    }

    // Update min date when date received changes
    dateReceivedInput.addEventListener('change', updateMinDate);

    // Set initial min date
    updateMinDate();

    function toggleCompletionFields() {
        const isCompleted = alreadyCompletedToggle.checked;
        completionFields.classList.toggle('d-none', !isCompleted);
        estimatedWrapper.classList.toggle('d-none', isCompleted);
        dateOfReleaseInput.required = isCompleted;

        if (recommendedLabel) {
            recommendedLabel.textContent = isCompleted ? 'Action Taken' : 'Recommended Action';
        }
        if (!isCompleted && dateOfReleaseInput) {
            dateOfReleaseInput.value = '';
        }
    }

    alreadyCompletedToggle.addEventListener('change', toggleCompletionFields);
    toggleCompletionFields();
});
</script>
@endsection
