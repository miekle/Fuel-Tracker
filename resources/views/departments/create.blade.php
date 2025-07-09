@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Department</h2>

    <form action="{{ route('departments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. City Tourism Office" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Department</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
