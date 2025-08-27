<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FuelTripLog;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\PurchaseOrder;
use PDF;
use Carbon\Carbon;

class FuelTripLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $logs = FuelTripLog::with(['vehicle', 'driver', 'recorder'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                return $query->whereHas('recorder', function ($q) use ($user) {
                    $q->where('assigned_department_id', $user->assigned_department_id);
                });
            })
            ->latest()
            ->get();

        return view('fuel_trip_logs.index', compact('logs'));
    }

    public function create()
    {

        $vehicles = Vehicle::all();
        $drivers = Driver::where('department_id', Auth::user()->assigned_department_id)->get();
        $purchaseOrders = PurchaseOrder::all();

        return view('fuel_trip_logs.create', compact('vehicles', 'drivers', 'purchaseOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'time_departed' => 'required|date_format:H:i',
            'time_returned' => 'required|date_format:H:i|after:time_departed',
            'liters' => 'required|numeric',
            'amount' => 'required|numeric',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required|string',
            'date_fueled' => 'required|date',
        ]);

        $user = Auth::user();

        // Parse times to 24-hour format
        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        // Conflict checks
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
            'purchase_order_id' => $request->purchase_order_id, // matches your form
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'recorded_by' => Auth::id(),
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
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
                'vehicles' => Vehicle::all(),
                'drivers' => Driver::all(),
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
            'liters' => 'required|numeric',
            'amount' => 'required|numeric',
            'fuel_type' => 'required|in:diesel,gasoline',
            'place_visited' => 'required',
            'date_fueled' => 'required|date',
        ]);

        $timeDeparted = Carbon::createFromFormat('H:i', $request->time_departed)->format('H:i');
        $timeReturned = Carbon::createFromFormat('H:i', $request->time_returned)->format('H:i');

        $log->update([
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'time_departed' => $timeDeparted,
            'time_returned' => $timeReturned,
            'liters' => $request->liters,
            'amount' => $request->amount,
            'fuel_type' => $request->fuel_type,
            'place_visited' => $request->place_visited,
            'date_fueled' => $request->date_fueled,
        ]);

        return redirect()->route('fuel_trip_logs.index')->with('success', 'Fuel Trip Log updated successfully.');
    }

    public function editStatus(FuelTripLog $log)
    {
        $user = Auth::user();

        if ($user->role !== 'accountant') {
            abort(403, 'Only accountants can access this page.');
        }

        return view('fuel_trip_logs.edit_status', compact('log'));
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

        $log->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('fuel_trip_logs.index')->with('success', 'Fuel Trip Log status updated.');
    }

    public function exportPDF()
    {
        $user = Auth::user();

        $logs = FuelTripLog::with(['vehicle', 'driver', 'recorder'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                return $query->whereHas('recorder', function ($q) use ($user) {
                    $q->where('assigned_department_id', $user->assigned_department_id);
                });
            })
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = PDF::loadView('fuel_trip_logs.pdf', compact('logs', 'department'))
        ->setPaper('a4', 'landscape');
        return $pdf->download('all-fuel-trip-logs.pdf');
    }

    public function exportSelectedPDF(Request $request)
    {
        $request->validate([
            'log_ids' => 'required|array',
            'log_ids.*' => 'exists:fuel_trip_logs,id',
        ]);

        $logs = FuelTripLog::with(['vehicle', 'driver', 'department', 'recorder.department'])
            ->whereIn('id', $request->log_ids)
            ->get();

        $department = Auth::user()->department ?? null;

        $pdf = PDF::loadView('fuel_trip_logs.pdf', compact('logs', 'department'))
        ->setPaper('a4', 'landscape');
        return $pdf->download('fuel_trip_logs.pdf');
    }

    public function exportByDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();

        $logs = FuelTripLog::with(['vehicle', 'driver', 'recorder', 'department'])
            ->when($user->role === 'staff', function($query) use ($user) {
                $query->whereHas('recorder', fn($q) => $q->where('assigned_department_id', $user->assigned_department_id));
            })
            ->whereBetween('date_fueled', [$request->start_date, $request->end_date])
            ->latest()
            ->get();

        $department = $user->department ?? null;

        $pdf = PDF::loadView('fuel_trip_logs.pdf', compact('logs', 'department'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('fuel_trip_logs_' . now()->format('Ymd_His') . '.pdf');
    }
}
