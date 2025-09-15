<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FuelTripLog;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\PurchaseOrder;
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
            ->with(['vehicle', 'driver', 'recorder.department', 'department', 'purchaseOrder'])
            ->where('status', $status)
            ->latest()
            ->get();

        return view('fuel_trip_logs.index', compact('logs', 'status', 'pendingCount', 'confirmedCount'));
    }

    public function create()
    {
        $vehicles = Vehicle::with(['department', 'latestRepair'])->get();
        $drivers = Driver::where('department_id', Auth::user()->assigned_department_id)->get();
        $purchaseOrders = PurchaseOrder::where(function ($q) {
                $q->whereNull('remaining_liters')
                  ->orWhere('remaining_liters', '>', 0);
            })
            ->orderByDesc('purchase_order_date')
            ->get();

        return view('fuel_trip_logs.create', compact('vehicles', 'drivers', 'purchaseOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'time_departed' => 'required|date_format:H:i',
            'time_returned' => 'required|date_format:H:i|after:time_departed',
            'start_odometer' => 'nullable|integer|min:0',
            'end_odometer' => 'nullable|integer|min:0|gte:start_odometer',
            'liters' => 'required|numeric|min:1',
            'amount' => 'required|numeric',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required|string',
            'date_fueled' => 'required|date',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
        ]);

        $user = Auth::user();
        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);

        // Block under-repair vehicles
        $vehicle = Vehicle::with('latestRepair')->findOrFail($request->vehicle_id);
        if ($vehicle->is_under_repair) {
            return back()->withErrors(['vehicle_id' => 'Selected vehicle is currently under repair.'])->withInput();
        }

        if ($request->liters > $purchaseOrder->remaining_liters_safe) {
            return back()->withErrors(['liters' => 'Requested liters exceed remaining liters in this Purchase Order.'])->withInput();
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

        FuelTripLog::create([
            'trip_ticket_number' => $request->trip_ticket_number,
            'delivery_receipt_number' => $request->delivery_receipt_number,
            'purchase_order_id' => $request->purchase_order_id,
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'recorded_by' => $user->id,
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
            'start_odometer' => $request->start_odometer,
            'end_odometer' => $request->end_odometer,
            'liters' => $request->liters,
            'amount' => $request->amount,
            'fuel_type' => $request->fuel_type,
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
            return view('fuel_trip_logs.edit', [
                'log' => $log,
                'vehicles' => Vehicle::with(['department','latestRepair'])->get(),
                'drivers' => Driver::all(),
                'purchaseOrders' => PurchaseOrder::where(function ($q) use ($log) {
                        $q->whereNull('remaining_liters')
                          ->orWhere('remaining_liters', '>', 0)
                          ->orWhere('id', $log->purchase_order_id);
                    })
                    ->orderByDesc('purchase_order_date')
                    ->get(),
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

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'time_departed' => 'required|date_format:H:i',
            'time_returned' => 'required|date_format:H:i|after:time_departed',
            'start_odometer' => 'nullable|integer|min:0',
            'end_odometer' => 'nullable|integer|min:0|gte:start_odometer',
            'liters' => 'required|numeric|min:1',
            'amount' => 'required|numeric',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required',
            'date_fueled' => 'required|date',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
        ]);

        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);

        if ($request->liters > $purchaseOrder->remaining_liters_safe) {
            return back()->withErrors(['liters' => 'Requested liters exceed remaining liters in this Purchase Order.'])->withInput();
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

        $log->update([
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'purchase_order_id' => $request->purchase_order_id,
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
            'start_odometer' => $request->start_odometer,
            'end_odometer' => $request->end_odometer,
            'liters' => $request->liters,
            'amount' => $request->amount,
            'fuel_type' => $request->fuel_type,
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

        if ($log->purchase_order_id && $log->liters) {
            $purchaseOrder = PurchaseOrder::find($log->purchase_order_id);
            if ($purchaseOrder) {
                if ($previousStatus !== 'confirmed' && $request->status === 'confirmed') {
                    $purchaseOrder->decrementRemainingLiters((float)$log->liters);
                }

                if ($previousStatus === 'confirmed' && $request->status !== 'confirmed') {
                    $purchaseOrder->incrementRemainingLiters((float)$log->liters);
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

        $logs = FuelTripLog::with(['vehicle', 'driver', 'department', 'purchaseOrder'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                return $query->whereHas('recorder', function ($q) use ($user) {
                    $q->where('assigned_department_id', $user->assigned_department_id);
                });
            })
            ->where('status', $status)
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = Pdf::loadView('fuel_trip_logs.pdf', compact('logs', 'department'))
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

        $logs = FuelTripLog::with(['vehicle', 'driver', 'department', 'purchaseOrder'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->whereHas('recorder', fn($q) => $q->where('assigned_department_id', $user->assigned_department_id));
            })
            ->where('status', $status)
            ->whereBetween('date_fueled', [$request->start_date, $request->end_date])
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = Pdf::loadView('fuel_trip_logs.pdf', compact('logs', 'department'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("fuel_trip_logs_{$status}_" . now()->format('Ymd_His') . '.pdf');
    }
}
