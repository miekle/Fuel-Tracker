<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::latest()->get();

        return view('purchase_orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        return view('purchase_orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_number' => 'required|unique:purchase_orders',
            'purchase_order_date'   => 'required|date',
            'supplier'              => 'required|string|max:255',
            'liters'                => 'required|numeric|min:0',
            'fuel_type'             => 'required|string|max:100',
            'price_per_liter'       => 'required|numeric|min:0',
            'purpose'               => 'nullable|string|max:500',
            'category'              => 'nullable|string|max:255',
            'remarks'               => 'nullable|string|max:500',
        ]);

        $data = $request->all();
        if (!array_key_exists('remaining_liters', $data) || $data['remaining_liters'] === null) {
            $data['remaining_liters'] = $data['liters'];
        }
        PurchaseOrder::create($data);

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order added successfully!');
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        return view('purchase_orders.edit', compact('purchaseOrder'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'purchase_order_number' => 'required|unique:purchase_orders,purchase_order_number,' . $purchaseOrder->id,
            'purchase_order_date'   => 'required|date',
            'supplier'              => 'required|string|max:255',
            'liters'                => 'required|numeric|min:0',
            'fuel_type'             => 'required|string|max:100',
            'price_per_liter'       => 'required|numeric|min:0',
            'purpose'               => 'nullable|string|max:500',
            'category'              => 'nullable|string|max:255',
            'remarks'               => 'nullable|string|max:500',
        ]);

        $purchaseOrder->update($request->all());

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order updated successfully!');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order deleted successfully!');
    }
}
