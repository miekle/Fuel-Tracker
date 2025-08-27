@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Purchase Orders</h2>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Add Purchase Order Button (Admin & Staff only) --}}
    @role('admin|staff')
    <div class="d-flex gap-2 mb-3">
        <a href="{{ route('purchase_orders.create') }}" class="btn btn-primary">Add Purchase Order</a>
    </div>
    @endrole

    {{-- Search Bar --}}
    <div class="mb-3">
        <input type="text" id="search-input" class="form-control" placeholder="Search by any column...">
    </div>

    {{-- Purchase Orders Table --}}
    <table class="table table-striped table-hover" id="purchase-orders-table">
        <thead class="table-light">
            <tr>
                <th>PO Number</th>
                <th>PO Date</th>
                <th>Supplier</th>
                <th>Fuel Type</th>
                <th>Liters</th>
                <th>Price Per Liter</th>
                <th>Total Amount</th>
                <th>Purpose</th>
                <th>Category</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrders as $po)
            <tr>
                <td>{{ $po->purchase_order_number }}</td>
                <td>{{ \Carbon\Carbon::parse($po->purchase_order_date)->format('F d, Y') }}</td>
                <td>{{ $po->supplier }}</td>
                <td>{{ $po->fuel_type }}</td>
                <td>{{ number_format($po->liters, 2) }}</td>
                <td>₱{{ number_format($po->price_per_liter, 2) }}</td>
                <td>₱{{ number_format($po->liters * $po->price_per_liter, 2) }}</td>
                <td>{{ $po->purpose ?? '—' }}</td>
                <td>{{ $po->category ?? '—' }}</td>
                <td>{{ $po->remarks ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search-input');
    const rows = document.querySelectorAll('#purchase-orders-table tbody tr');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
});
</script>
@endsection
