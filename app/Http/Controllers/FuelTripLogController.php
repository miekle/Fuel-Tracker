<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FuelTripLog;
use App\Models\Driver;
use App\Models\Vehicle;
use PDF;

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
        $drivers = Driver::all();
        return view('fuel_trip_logs.create', compact('vehicles', 'drivers'));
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
            'place_visited' => 'required',
            'date_fueled' => 'required|date',
        ]);

        $vehicleOverlap = FuelTripLog::where('vehicle_id', $request->vehicle_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where(function ($query) use ($request) {
                $query->whereBetween('time_departed', [$request->time_departed, $request->time_returned])
                    ->orWhereBetween('time_returned', [$request->time_departed, $request->time_returned])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('time_departed', '<=', $request->time_departed)
                            ->where('time_returned', '>=', $request->time_returned);
                    });
            })->exists();

        if ($vehicleOverlap) {
            return back()
                ->withErrors(['overlap' => 'This vehicle is already scheduled during that time.'])
                ->withInput();
        }

        $driverOverlap = FuelTripLog::where('driver_id', $request->driver_id)
            ->whereDate('date_fueled', $request->date_fueled)
            ->where(function ($query) use ($request) {
                $query->whereBetween('time_departed', [$request->time_departed, $request->time_returned])
                    ->orWhereBetween('time_returned', [$request->time_departed, $request->time_returned])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('time_departed', '<=', $request->time_departed)
                            ->where('time_returned', '>=', $request->time_returned);
                    });
            })->exists();

        if ($driverOverlap) {
            return back()
                ->withErrors(['overlap' => 'This driver is already scheduled during that time.'])
                ->withInput();
        }

        $ticketNumber = FuelTripLog::generateTripTicketNumber();

        FuelTripLog::create([
            'trip_ticket_number' => $ticketNumber,
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'recorded_by' => Auth::id(),
            'time_departed' => $request->time_departed,
            'time_returned' => $request->time_returned,
            'liters' => $request->liters,
            'amount' => $request->amount,
            'fuel_type' => $request->fuel_type,
            'place_visited' => $request->place_visited,
            'date_fueled' => $request->date_fueled,
        ]);

        return redirect()
            ->route('fuel_trip_logs.index')
            ->with('success', 'Fuel Trip Log created successfully.');
    }

    public function edit(FuelTripLog $log)
    {
        return view('fuel_trip_logs.edit', compact('log'));
    }

    public function updateStatus(Request $request, FuelTripLog $log)
    {
        $request->validate([
            'status' => 'required|in:pending,cancelled,confirmed'
        ]);

        $log->update(['status' => $request->status]);

        return redirect()
            ->route('fuel_trip_logs.index')
            ->with('success', 'Fuel Trip Log status updated successfully.');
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

        $pdf = PDF::loadView('fuel_trip_logs.pdf', compact('logs'));
        return $pdf->download('fuel-trip-logs.pdf');
    }
}
