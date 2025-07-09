<?php

namespace App\Http\Controllers;

use App\Models\TripLog;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripLogController extends Controller
{
    public function index()
    {
        $tripLogs = TripLog::with(['vehicle', 'driver', 'confirmedBy'])->get();
        return view('trip_logs.index', compact('tripLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        return view('trip_logs.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_number'   => 'required|unique:trip_logs,ticket_number',
            'trip_date'       => 'required|date',
            'vehicle_id'      => 'required|exists:vehicles,id',
            'driver_id'       => 'required|exists:drivers,id',
            'time_departed'   => 'required|date_format:H:i',
            'time_returned'   => 'required|date_format:H:i|after_or_equal:time_departed',
            'place_visited'   => 'required|string|max:255',
            'fuel_type'       => 'required|string|max:255',
            'liters'          => 'nullable|numeric|min:0',
            'amount'          => 'nullable|numeric|min:0',
            'status'          => 'in:pending,confirmed',
        ]);

        TripLog::create([
            'ticket_number'   => $request->ticket_number,
            'trip_date'       => $request->trip_date,
            'vehicle_id'      => $request->vehicle_id,
            'driver_id'       => $request->driver_id,
            'time_departed'   => $request->time_departed,
            'time_returned'   => $request->time_returned,
            'place_visited'   => $request->place_visited,
            'fuel_type'       => $request->fuel_type,
            'liters'          => $request->liters,
            'amount'          => $request->amount,
            'status'          => $request->status ?? 'pending',
            'confirmed_by'    => $request->status === 'confirmed' ? Auth::id() : null,
        ]);

        return redirect()->route('trip_logs.index')->with('success', 'Trip log created successfully.');
    }

    public function show(TripLog $tripLog)
    {
        return view('trip_logs.show', compact('tripLog'));
    }

    public function edit(TripLog $tripLog)
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        return view('trip_logs.edit', compact('tripLog', 'vehicles', 'drivers'));
    }

    public function update(Request $request, TripLog $tripLog)
    {
        $request->validate([
            'ticket_number'   => 'required|unique:trip_logs,ticket_number,' . $tripLog->id,
            'trip_date'       => 'required|date',
            'vehicle_id'      => 'required|exists:vehicles,id',
            'driver_id'       => 'required|exists:drivers,id',
            'time_departed'   => 'required|date_format:H:i',
            'time_returned'   => 'required|date_format:H:i|after_or_equal:time_departed',
            'place_visited'   => 'required|string|max:255',
            'fuel_type'       => 'required|string|max:255',
            'liters'          => 'nullable|numeric|min:0',
            'amount'          => 'nullable|numeric|min:0',
            'status'          => 'in:pending,confirmed',
        ]);

        $tripLog->update([
            'ticket_number'   => $request->ticket_number,
            'trip_date'       => $request->trip_date,
            'vehicle_id'      => $request->vehicle_id,
            'driver_id'       => $request->driver_id,
            'time_departed'   => $request->time_departed,
            'time_returned'   => $request->time_returned,
            'place_visited'   => $request->place_visited,
            'fuel_type'       => $request->fuel_type,
            'liters'          => $request->liters,
            'amount'          => $request->amount,
            'status'          => $request->status,
            'confirmed_by'    => $request->status === 'confirmed' ? Auth::id() : null,
        ]);

        return redirect()->route('trip_logs.index')->with('success', 'Trip log updated successfully.');
    }

    public function destroy(TripLog $tripLog)
    {
        $tripLog->delete();
        return redirect()->route('trip_logs.index')->with('success', 'Trip log deleted successfully.');
    }
}
