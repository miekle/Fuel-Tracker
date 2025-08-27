@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Purchase Order</h2>
    <form action="{{ route('purchase_orders.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">P.O. Number</label>
            <input type="text" name="purchase_order_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">P.O. Date</label>
            <input type="date" name="purchase_order_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <input type="text" name="supplier" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Liters</label>
            <input type="number" step="0.01" name="liters" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fuel Type</label>
            <select name="fuel_type" class="form-control" required>
                <option value="Gasoline">Gasoline</option>
                <option value="Diesel">Diesel</option>
                <option value="Premix">Premix</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Price per Liter</label>
            <input type="number" step="0.01" name="price_per_liter" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Purpose</label>
            <textarea name="purpose" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Type of Fuel</label>
            <select name="type_of_fuel" class="form-control">
                <option value="Gasoline">Gasoline</option>
                <option value="Diesel">Diesel</option>
                <option value="Premix">Premix</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Add Purchase Order</button>
        <a href="{{ route('purchase_orders.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
