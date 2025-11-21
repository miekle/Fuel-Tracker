<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FuelTripLog;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderAllocation;
use App\Models\MotorpoolRepair;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class FuelTripLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $status = $request->query('status', 'pending');
        if (!in_array($status, ['pending', 'confirmed'])) {
            $status = 'pending';
        }

        $base = FuelTripLog::when($user->role === 'staff', function ($query) use ($user) {
            return $query->whereHas('recorder', function ($q) use ($user) {
                $q->where('assigned_department_id', $user->assigned_department_id);
            });
        });

        $pendingCount = (clone $base)->where('status', 'pending')->count();
        $confirmedCount = (clone $base)->where('status', 'confirmed')->count();

        $logs = (clone $base)
            ->with(['vehicle', 'driver', 'recorder.department', 'department', 'purchaseOrder', 'purchaseOrderAllocation'])
            ->where('status', $status)
            ->latest()
            ->get();

        return view('fuel_trip_logs.index', compact('logs', 'status', 'pendingCount', 'confirmedCount'));
    }

    public function create()
    {
        $vehicles = Vehicle::with(['department', 'latestRepair', 'fuelTypes'])->get();
        $drivers = Driver::where('department_id', Auth::user()->assigned_department_id)->get();
        $purchaseOrderAllocations = $this->availableAllocationsForUser(Auth::user());

        return view('fuel_trip_logs.create', compact('vehicles', 'drivers', 'purchaseOrderAllocations'));
    }

    public function store(Request $request)
    {
        if ($request->filled('fuel_type')) {
            $request->merge(['fuel_type' => strtolower($request->fuel_type)]);
        }

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'time_departed' => 'required|date_format:H:i',
            'time_returned' => 'required|date_format:H:i|after:time_departed',
            'start_odometer' => 'nullable|integer|min:0',
            'end_odometer' => 'nullable|integer|min:0|gte:start_odometer',
            'liters' => 'required|numeric|min:1',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required|string',
            'date_fueled' => 'required|date',
            'purchase_order_allocation_id' => 'required|exists:purchase_order_allocations,id',
        ]);

        $user = Auth::user();
        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        $allocation = PurchaseOrderAllocation::with('purchaseOrder')->findOrFail($request->purchase_order_allocation_id);
        $this->ensureAllocationVisibility($allocation, $user);

        if (strtolower($request->fuel_type) !== strtolower($allocation->fuel_type)) {
            return back()->withErrors(['fuel_type' => 'Selected vehicle fuel type does not match the purchase order allocation.'])->withInput();
        }

        if ($request->liters > $allocation->remaining_liters_safe) {
            return back()->withErrors(['liters' => 'Requested liters exceed remaining liters in this Purchase Order allocation.'])->withInput();
        }

        // Block under-repair vehicles (current status check)
        $vehicle = Vehicle::with(['latestRepair', 'fuelTypes'])->findOrFail($request->vehicle_id);
        if ($vehicle->is_under_repair) {
            return back()->withErrors(['vehicle_id' => 'Selected vehicle is currently under repair.'])->withInput();
        }

        // Check if vehicle was under repair on the date_fueled date
        $repairConflict = $this->checkVehicleRepairConflict($request->vehicle_id, $request->date_fueled);
        if ($repairConflict) {
            return back()->withErrors(['date_fueled' => $repairConflict])->withInput();
        }

        if (!in_array($request->fuel_type, $vehicle->allowedFuelTypes(), true)) {
            return back()->withErrors(['fuel_type' => 'Selected fuel type is not allowed for this vehicle.'])->withInput();
        }

        // Vehicle conflict
        $vehicleConflict = FuelTripLog::where('vehicle_id', $request->vehicle_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where(function ($q) use ($timeDeparted, $timeReturned) {
                $q->whereBetween('time_departed', [$timeDeparted, $timeReturned])
                  ->orWhereBetween('time_returned', [$timeDeparted, $timeReturned])
                  ->orWhere(function ($sub) use ($timeDeparted, $timeReturned) {
                      $sub->where('time_departed', '<=', $timeDeparted)
                          ->where('time_returned', '>=', $timeReturned);
                  });
            })->exists();

        if ($vehicleConflict) {
            return back()->withErrors(['overlap' => 'This vehicle is already scheduled during that time.'])->withInput();
        }

        // Driver conflict
        $driverConflict = FuelTripLog::where('driver_id', $request->driver_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where(function ($q) use ($timeDeparted, $timeReturned) {
                $q->whereBetween('time_departed', [$timeDeparted, $timeReturned])
                  ->orWhereBetween('time_returned', [$timeDeparted, $timeReturned])
                  ->orWhere(function ($sub) use ($timeDeparted, $timeReturned) {
                      $sub->where('time_departed', '<=', $timeDeparted)
                          ->where('time_returned', '>=', $timeReturned);
                  });
            })->exists();

        if ($driverConflict) {
            return back()->withErrors(['overlap' => 'This driver is already scheduled during that time.'])->withInput();
        }

        $vehicle = Vehicle::with(['fuelTypes'])->findOrFail($request->vehicle_id);
        if (!in_array($request->fuel_type, $vehicle->allowedFuelTypes(), true)) {
            return back()->withErrors(['fuel_type' => 'Selected fuel type is not allowed for this vehicle.'])->withInput();
        }

        $amount = round(((float)$request->liters) * (float)$allocation->price_per_liter, 2);

        FuelTripLog::create([
            'trip_ticket_number' => $request->trip_ticket_number,
            'delivery_receipt_number' => $request->delivery_receipt_number,
            'purchase_order_id' => $allocation->purchase_order_id,
            'purchase_order_allocation_id' => $allocation->id,
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'recorded_by' => $user->id,
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
            'start_odometer' => $request->start_odometer,
            'end_odometer' => $request->end_odometer,
            'liters' => $request->liters,
            'amount' => $amount,
            'fuel_type' => $allocation->fuel_type,
            'place_visited' => $request->place_visited,
            'date_fueled' => $request->date_fueled,
            'department_id' => $user->assigned_department_id,
        ]);

        return redirect()->route('fuel_trip_logs.index')->with('success', 'Fuel Trip Log created successfully.');
    }

    public function edit(FuelTripLog $log)
    {
        $user = Auth::user();

        if ($user->role === 'staff' && $log->status === 'pending' && $log->recorded_by === $user->id) {
            $allocations = $this->availableAllocationsForUser($user, $log->purchase_order_allocation_id);

            return view('fuel_trip_logs.edit', [
                'log' => $log,
                'vehicles' => Vehicle::with(['department','latestRepair','fuelTypes'])->get(),
                'drivers' => Driver::all(),
                'purchaseOrderAllocations' => $allocations,
            ]);
        }

        abort(403, 'Unauthorized access to edit.');
    }


    public function update(Request $request, FuelTripLog $log)
    {
        $user = Auth::user();

        if ($user->role !== 'staff' || $log->recorded_by !== $user->id || $log->status !== 'pending') {
            abort(403, 'Unauthorized staff update.');
        }

        if ($request->filled('fuel_type')) {
            $request->merge(['fuel_type' => strtolower($request->fuel_type)]);
        }

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'time_departed' => 'required|date_format:H:i',
            'time_returned' => 'required|date_format:H:i|after:time_departed',
            'start_odometer' => 'nullable|integer|min:0',
            'end_odometer' => 'nullable|integer|min:0|gte:start_odometer',
            'liters' => 'required|numeric|min:1',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required',
            'date_fueled' => 'required|date',
            'purchase_order_allocation_id' => 'required|exists:purchase_order_allocations,id',
        ]);

        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        $allocation = PurchaseOrderAllocation::with('purchaseOrder')->findOrFail($request->purchase_order_allocation_id);
        $this->ensureAllocationVisibility($allocation, $user);

        if (strtolower($request->fuel_type) !== strtolower($allocation->fuel_type)) {
            return back()->withErrors(['fuel_type' => 'Selected vehicle fuel type does not match the purchase order allocation.'])->withInput();
        }

        if ($request->liters > $allocation->remaining_liters_safe + ($log->status === 'confirmed' ? (float)$log->liters : 0)) {
            return back()->withErrors(['liters' => 'Requested liters exceed remaining liters in this Purchase Order allocation.'])->withInput();
        }

        // Vehicle conflict (ignore current log)
        $vehicleConflict = FuelTripLog::where('vehicle_id', $request->vehicle_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where('id', '!=', $log->id)
            ->where(function ($q) use ($timeDeparted, $timeReturned) {
                $q->whereBetween('time_departed', [$timeDeparted, $timeReturned])
                  ->orWhereBetween('time_returned', [$timeDeparted, $timeReturned])
                  ->orWhere(function ($sub) use ($timeDeparted, $timeReturned) {
                      $sub->where('time_departed', '<=', $timeDeparted)
                          ->where('time_returned', '>=', $timeReturned);
                  });
            })->exists();

        if ($vehicleConflict) {
            return back()->withErrors(['overlap' => 'This vehicle is already scheduled during that time.'])->withInput();
        }

        // Driver conflict (ignore current log)
        $driverConflict = FuelTripLog::where('driver_id', $request->driver_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where('id', '!=', $log->id)
            ->where(function ($q) use ($timeDeparted, $timeReturned) {
                $q->whereBetween('time_departed', [$timeDeparted, $timeReturned])
                  ->orWhereBetween('time_returned', [$timeDeparted, $timeReturned])
                  ->orWhere(function ($sub) use ($timeDeparted, $timeReturned) {
                      $sub->where('time_departed', '<=', $timeDeparted)
                          ->where('time_returned', '>=', $timeReturned);
                  });
            })->exists();

        if ($driverConflict) {
            return back()->withErrors(['overlap' => 'This driver is already scheduled during that time.'])->withInput();
        }

        // Check if vehicle was under repair on the date_fueled date
        $repairConflict = $this->checkVehicleRepairConflict($request->vehicle_id, $request->date_fueled);
        if ($repairConflict) {
            return back()->withErrors(['date_fueled' => $repairConflict])->withInput();
        }

        $amount = round(((float)$request->liters) * (float)$allocation->price_per_liter, 2);

        $log->update([
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'purchase_order_id' => $allocation->purchase_order_id,
            'purchase_order_allocation_id' => $allocation->id,
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
            'start_odometer' => $request->start_odometer,
            'end_odometer' => $request->end_odometer,
            'liters' => $request->liters,
            'amount' => $amount,
            'fuel_type' => $allocation->fuel_type,
            'place_visited' => $request->place_visited,
            'date_fueled' => $request->date_fueled,
        ]);

        return redirect()->route('fuel_trip_logs.index')->with('success', 'Fuel Trip Log updated successfully.');
    }

    public function updateStatus(Request $request, FuelTripLog $log)
    {
        $user = Auth::user();

        if ($user->role !== 'accountant') {
            abort(403, 'Only accountants can update status.');
        }

        $request->validate([
            'status' => 'required|in:pending,cancelled,confirmed',
            'remarks' => 'nullable|string|max:1000'
        ]);

        $remarks = $request->status === 'confirmed' ? null : $request->remarks;

        $previousStatus = $log->status;
        $log->update([
            'status' => $request->status,
            'remarks' => $remarks,
        ]);

        if ($log->purchase_order_allocation_id && $log->liters) {
            $allocation = PurchaseOrderAllocation::with('purchaseOrder')->find($log->purchase_order_allocation_id);
            if ($allocation) {
                if ($previousStatus !== 'confirmed' && $request->status === 'confirmed') {
                    $allocation->decrementRemainingLiters((float)$log->liters);
                }

                if ($previousStatus === 'confirmed' && $request->status !== 'confirmed') {
                    $allocation->incrementRemainingLiters((float)$log->liters);
                }
            }
        }

        return redirect()->route('fuel_trip_logs.index')->with('success', 'Fuel Trip Log status updated.');
    }

    // ✅ Export All
    public function exportPDF(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status', 'pending');
        if (!in_array($status, ['pending', 'confirmed'])) {
            $status = 'pending';
        }

        $logs = FuelTripLog::with(['vehicle', 'driver', 'department', 'purchaseOrder', 'purchaseOrderAllocation'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                return $query->whereHas('recorder', function ($q) use ($user) {
                    $q->where('assigned_department_id', $user->assigned_department_id);
                });
            })
            ->when($request->filled('purchase_order_id'), function ($query) use ($request) {
                $query->where('purchase_order_id', $request->purchase_order_id);
            })
            ->where('status', $status)
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = Pdf::loadView('fuel_trip_logs.pdf', [
                'logs' => $logs,
                'department' => $department,
                'summary' => $this->buildExportSummary($logs, $request->query('start_date'), $request->query('end_date'))
            ])
            ->setPaper('a4', 'landscape');

        return $pdf->download("fuel_trip_logs_{$status}_" . now()->format('Ymd_His') . '.pdf');
    }

    // ✅ Export By Date
    public function exportByDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();
        $status = $request->query('status', 'pending');
        if (!in_array($status, ['pending', 'confirmed'])) {
            $status = 'pending';
        }

        $logs = FuelTripLog::with(['vehicle', 'driver', 'department', 'purchaseOrder', 'purchaseOrderAllocation'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->whereHas('recorder', fn($q) => $q->where('assigned_department_id', $user->assigned_department_id));
            })
            ->where('status', $status)
            ->whereBetween('date_fueled', [$request->start_date, $request->end_date])
            ->when($request->filled('purchase_order_id'), function ($query) use ($request) {
                $query->where('purchase_order_id', $request->purchase_order_id);
            })
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = Pdf::loadView('fuel_trip_logs.pdf', [
                'logs' => $logs,
                'department' => $department,
                'summary' => $this->buildExportSummary($logs, $request->start_date, $request->end_date)
            ])
            ->setPaper('a4', 'landscape');

        return $pdf->download("fuel_trip_logs_{$status}_" . now()->format('Ymd_His') . '.pdf');
    }

    protected function availableAllocationsForUser($user, ?int $includeAllocationId = null)
    {
        $query = PurchaseOrderAllocation::with(['purchaseOrder.department'])
            ->where('remaining_liters', '>', 0);

        $query = $this->applyAllocationScope($query, $user);

        $allocations = $query->orderByDesc('id')->get();

        if ($includeAllocationId && !$allocations->contains('id', $includeAllocationId)) {
            $extra = PurchaseOrderAllocation::with('purchaseOrder.department')->find($includeAllocationId);
            if ($extra) {
                $this->ensureAllocationVisibility($extra, $user);
                $allocations->push($extra);
            }
        }

        return $allocations;
    }

    protected function applyAllocationScope($query, $user)
    {
        return $query->whereHas('purchaseOrder', function ($poQuery) use ($user) {
            if ($user->role === 'staff') {
                $poQuery->where(function ($inner) use ($user) {
                    $inner->where('department_id', $user->assigned_department_id)
                          ->orWhere('shared_across_departments', true);
                });
            }
        });
    }

    protected function ensureAllocationVisibility(PurchaseOrderAllocation $allocation, $user): void
    {
        $purchaseOrder = $allocation->purchaseOrder;

        if ($user->role === 'staff' && $purchaseOrder) {
            $isSameDepartment = $purchaseOrder->department_id === $user->assigned_department_id;
            if (!$isSameDepartment && !$purchaseOrder->shared_across_departments) {
                abort(403, 'You are not allowed to use this purchase order.');
            }
        }
    }

    protected function buildExportSummary($logs, $startDate = null, $endDate = null): array
    {
        $allocations = $logs->pluck('purchaseOrderAllocation')->filter()->unique('id');
        $grouped = $allocations->groupBy(fn ($allocation) => $allocation->purchase_order_id);

        $fuelTotals = [
            'gasoline' => ['liters' => 0, 'amount' => 0],
            'diesel' => ['liters' => 0, 'amount' => 0],
        ];

        $poSummaries = $grouped->map(function ($allocationsForPo) use (&$fuelTotals, $startDate, $endDate) {
            $po = $allocationsForPo->first()->purchaseOrder;

            return $allocationsForPo->map(function ($allocation) use ($po, &$fuelTotals, $startDate, $endDate) {
                $fuelType = strtolower($allocation->fuel_type);

                $allLogs = FuelTripLog::where('purchase_order_allocation_id', $allocation->id)
                    ->where('status', 'confirmed');

                $previousLogs = (clone $allLogs);
                if ($startDate) {
                    $previousLogs->where('date_fueled', '<', $startDate);
                }

                $currentLogs = (clone $allLogs);
                if ($startDate && $endDate) {
                    $currentLogs->whereBetween('date_fueled', [$startDate, $endDate]);
                }

                $originalLiters = (float) $allocation->liters;
                $previousLiters = $previousLogs->sum('liters');
                $previousAmount = $previousLogs->sum('amount');
                $currentLiters = $currentLogs->sum('liters');
                $currentAmount = $currentLogs->sum('amount');
                $remainingLiters = (float) $allocation->remaining_liters;
                $remainingAmount = $remainingLiters * (float) $allocation->price_per_liter;

                if (isset($fuelTotals[$fuelType])) {
                    $fuelTotals[$fuelType]['liters'] += $currentLiters;
                    $fuelTotals[$fuelType]['amount'] += $currentAmount;
                }

                return [
                    'po_number' => $po->purchase_order_number,
                    'fuel_type' => ucfirst($fuelType),
                    'rows' => [
                        ['label' => 'Original Allocation', 'liters' => $originalLiters, 'amount' => $originalLiters * (float) $allocation->price_per_liter],
                        ['label' => 'Previous Balance', 'liters' => $previousLiters, 'amount' => $previousAmount],
                        ['label' => 'Current Consumption', 'liters' => $currentLiters, 'amount' => $currentAmount],
                        ['label' => 'Final Balance', 'liters' => $remainingLiters, 'amount' => $remainingAmount],
                    ],
                ];
            });
        });

        return [
            'po_summaries' => $poSummaries,
            'fuel_totals' => $fuelTotals,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    /**
     * Check if a vehicle was under repair on a specific date
     * 
     * @param int $vehicleId
     * @param string $dateFueled (Y-m-d format)
     * @return string|null Error message if conflict exists, null otherwise
     */
    protected function checkVehicleRepairConflict(int $vehicleId, string $dateFueled): ?string
    {
        $fueledDate = Carbon::parse($dateFueled)->startOfDay();
        
        // Find all repairs for this vehicle
        $repairs = MotorpoolRepair::where('vehicle_id', $vehicleId)
            ->whereIn('status', ['under-repair', 'unserviceable', 'released'])
            ->get();

        foreach ($repairs as $repair) {
            $dateReceived = Carbon::parse($repair->date_received)->startOfDay();
            
            // Determine the end date of the repair period
            $repairEndDate = null;
            
            if ($repair->status === 'released') {
                // If released, repair period ends on date_of_release
                if ($repair->date_of_release) {
                    $repairEndDate = Carbon::parse($repair->date_of_release)->startOfDay();
                } else {
                    // If released but no release date, skip (shouldn't happen but handle gracefully)
                    continue;
                }
            } elseif (in_array($repair->status, ['under-repair', 'unserviceable'])) {
                if ($repair->date_of_release) {
                    // If under repair/unserviceable but has release date, repair period ends there
                    $repairEndDate = Carbon::parse($repair->date_of_release)->startOfDay();
                } else {
                    // If still under repair/unserviceable with no release date, it's ongoing
                    // Any date on or after date_received is invalid
                    if ($fueledDate->greaterThanOrEqualTo($dateReceived)) {
                        $statusLabel = ucfirst(str_replace('-', ' ', $repair->status));
                        $receivedDate = $dateReceived->format('M d, Y');
                        return "This vehicle was {$statusLabel} starting from {$receivedDate}. Cannot create fuel trip log for this date.";
                    }
                    continue; // Date is before repair started, no conflict
                }
            }

            // Check if the fueled date falls within the repair period (date_received to repairEndDate)
            if ($repairEndDate) {
                if ($fueledDate->greaterThanOrEqualTo($dateReceived) && $fueledDate->lessThanOrEqualTo($repairEndDate)) {
                    $statusLabel = ucfirst(str_replace('-', ' ', $repair->status));
                    $receivedDate = $dateReceived->format('M d, Y');
                    $endDate = $repairEndDate->format('M d, Y');
                    
                    if ($repair->status === 'released') {
                        return "This vehicle was under repair from {$receivedDate} to {$endDate}. Cannot create fuel trip log for this date.";
                    } else {
                        return "This vehicle was {$statusLabel} from {$receivedDate} to {$endDate}. Cannot create fuel trip log for this date.";
                    }
                }
            }
        }

        return null; // No conflict found
    }
}
