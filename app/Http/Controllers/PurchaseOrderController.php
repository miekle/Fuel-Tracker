<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\FuelTripLog;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $purchaseOrders = PurchaseOrder::with(['allocations', 'department'])
            ->latest()
            ->when(!($user->hasRole('admin') || $user->hasRole('accountant')), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('department_id', $user->assigned_department_id)
                      ->orWhere('shared_across_departments', true);
                });
            })
            ->get();

        return view('purchase_orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('purchase_orders.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_order_number' => 'required|unique:purchase_orders',
            'purchase_order_date'   => 'required|date',
            'supplier'              => 'required|string|max:255',
            'department_id'         => 'required|exists:departments,id',
            'purpose'               => 'nullable|string|max:500',
            'category'              => 'nullable|string|max:255',
            'remarks'               => 'nullable|string|max:500',
            'allocation_fuel_type'  => 'required|array|min:1',
            'allocation_fuel_type.*'=> 'required|string|max:50',
            'allocation_liters'     => 'required|array|min:1',
            'allocation_liters.*'   => 'required|numeric|min:0.01',
            'allocation_price_per_liter'   => 'required|array|min:1',
            'allocation_price_per_liter.*' => 'required|numeric|min:0',
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $isShared = $this->departmentIsCmo($department);

        $allocations = $this->buildAllocationPayload($request);
        $this->validateUniqueFuelTypes($allocations);
        $totalLiters = $allocations->sum('liters');
        $poAttributes = [
            'purchase_order_number' => $validated['purchase_order_number'],
            'purchase_order_date' => $validated['purchase_order_date'],
            'supplier' => $validated['supplier'],
            'department_id' => $validated['department_id'],
            'shared_across_departments' => $isShared,
            'purpose' => $validated['purpose'] ?? null,
            'category' => $validated['category'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'liters' => $totalLiters,
            'remaining_liters' => $totalLiters,
            'fuel_type' => $allocations->unique('fuel_type')->count() > 1
                ? 'Multiple'
                : $allocations->first()['fuel_type'],
            'price_per_liter' => $allocations->first()['price_per_liter'],
        ];

        DB::transaction(function () use ($poAttributes, $allocations) {
            $purchaseOrder = PurchaseOrder::create($poAttributes);
            foreach ($allocations as $allocation) {
                $purchaseOrder->allocations()->create($allocation);
            }
        });

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order added successfully!');
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('allocations');
        $departments = Department::orderBy('name')->get();
        return view('purchase_orders.edit', compact('purchaseOrder', 'departments'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'purchase_order_number' => 'required|unique:purchase_orders,purchase_order_number,' . $purchaseOrder->id,
            'purchase_order_date'   => 'required|date',
            'supplier'              => 'required|string|max:255',
            'department_id'         => 'required|exists:departments,id',
            'purpose'               => 'nullable|string|max:500',
            'category'              => 'nullable|string|max:255',
            'remarks'               => 'nullable|string|max:500',
            'allocation_id'         => 'nullable|array',
            'allocation_id.*'       => 'nullable|integer|exists:purchase_order_allocations,id',
            'allocation_fuel_type'  => 'required|array|min:1',
            'allocation_fuel_type.*'=> 'required|string|max:50',
            'allocation_liters'     => 'required|array|min:1',
            'allocation_liters.*'   => 'required|numeric|min:0.01',
            'allocation_price_per_liter'   => 'required|array|min:1',
            'allocation_price_per_liter.*' => 'required|numeric|min:0',
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $isShared = $this->departmentIsCmo($department);

        $allocations = $this->buildAllocationPayload($request, $request->allocation_id);
        $this->validateUniqueFuelTypes($allocations);
        $totalLiters = $allocations->sum('liters');

        DB::transaction(function () use ($purchaseOrder, $validated, $allocations, $totalLiters, $isShared) {
            $poAttributes = [
                'purchase_order_number' => $validated['purchase_order_number'],
                'purchase_order_date' => $validated['purchase_order_date'],
                'supplier' => $validated['supplier'],
                'department_id' => $validated['department_id'],
                'shared_across_departments' => $isShared,
                'purpose' => $validated['purpose'] ?? null,
                'category' => $validated['category'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'liters' => $totalLiters,
                'remaining_liters' => $totalLiters,
                'fuel_type' => $allocations->unique('fuel_type')->count() > 1
                    ? 'Multiple'
                    : $allocations->first()['fuel_type'],
                'price_per_liter' => $allocations->first()['price_per_liter'],
            ];

            $purchaseOrder->update($poAttributes);

            $existingIds = $purchaseOrder->allocations()->pluck('id')->toArray();
            $incomingIds = $allocations->pluck('allocation_id')->filter()->all();
            $idsToDelete = array_diff($existingIds, $incomingIds);

            foreach ($idsToDelete as $id) {
                if (FuelTripLog::where('purchase_order_allocation_id', $id)->exists()) {
                    abort(422, 'Cannot remove allocations that are already referenced by fuel trip logs.');
                }
                PurchaseOrderAllocation::where('id', $id)->delete();
            }

            foreach ($allocations as $allocation) {
                $allocationId = $allocation['allocation_id'] ?? null;
                $payload = [
                    'fuel_type' => $allocation['fuel_type'],
                    'liters' => $allocation['liters'],
                    'price_per_liter' => $allocation['price_per_liter'],
                ];

                if ($allocationId) {
                    /** @var PurchaseOrderAllocation $existing */
                    $existing = $purchaseOrder->allocations()->findOrFail($allocationId);
                    $usedLiters = (float)$existing->liters - (float)$existing->remaining_liters;
                    if ($payload['liters'] < $usedLiters) {
                        abort(422, 'Allocation liters cannot be less than the liters already consumed.');
                    }
                    $payload['remaining_liters'] = $payload['liters'] - $usedLiters;
                    $existing->update($payload);
                } else {
                    $payload['remaining_liters'] = $payload['liters'];
                    $purchaseOrder->allocations()->create($payload);
                }
            }

            $purchaseOrder->syncRemainingLitersFromAllocations();
        });

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order updated successfully!');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return redirect()->route('purchase_orders.index')
            ->with('success', 'Purchase Order deleted successfully!');
    }

    /**
     * Build allocation payload collection from request arrays.
     */
    protected function buildAllocationPayload(Request $request, ?array $allocationIds = null)
    {
        $fuelTypes = $request->input('allocation_fuel_type', []);
        $liters = $request->input('allocation_liters', []);
        $prices = $request->input('allocation_price_per_liter', []);

        return collect($fuelTypes)->map(function ($fuelType, $index) use ($liters, $prices, $allocationIds) {
            $litersValue = (float)($liters[$index] ?? 0);

            return [
                'allocation_id' => $allocationIds[$index] ?? null,
                'fuel_type' => strtolower($fuelType),
                'liters' => $litersValue,
                'remaining_liters' => $litersValue,
                'price_per_liter' => (float)($prices[$index] ?? 0),
            ];
        });
    }

    protected function departmentIsCmo(Department $department): bool
    {
        return strcasecmp($department->department_code ?? '', 'CMO') === 0;
    }

    protected function validateUniqueFuelTypes($allocations): void
    {
        $duplicates = $allocations->groupBy(fn($allocation) => strtolower($allocation['fuel_type']))
            ->filter(fn($group) => $group->count() > 1)
            ->keys();

        if ($duplicates->isNotEmpty()) {
            abort(422, 'Each purchase order can only have one allocation per fuel type.');
        }
    }
}
