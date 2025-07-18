@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Update Fuel Trip Log Status</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('fuel_trip_logs.edit_status', $log->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Trip Ticket # --}}
        <div class="mb-3">
            <label class="form-label">Trip Ticket #</label>
            <input type="text" value="{{ $log->trip_ticket_number }}" class="form-control" disabled>
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="pending" {{ $log->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $log->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="cancelled" {{ $log->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        {{-- Remarks --}}
        <div class="mb-3">
            <label class="form-label">Remarks (Optional)</label>
            <textarea name="remarks" class="form-control" rows="3" placeholder="Enter remarks here...">{{ old('remarks', $log->remarks) }}</textarea>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="{{ route('fuel_trip_logs.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
