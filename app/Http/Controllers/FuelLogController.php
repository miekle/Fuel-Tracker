<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuelLogController extends Controller
{
    public function index()
    {
        $fuelLogs = FuelLog::with(['vehicle', 'recordedBy'])->get();
        return view('fuel_logs.index', compact('fuelLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        return view('fuel_logs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id'   => 'required|exists:vehicles,id',
            'date_fueled'  => 'required|date',
            'fuel_type'    => 'required|string|max:255',
            'liters'       => 'required|numeric|min:0',
            'amount'       => 'required|numeric|min:0',
        ]);

        FuelLog::create([
            'vehicle_id'   => $request->vehicle_id,
            'recorded_by'  => Auth::id(),
            'date_fueled'  => $request->date_fueled,
            'fuel_type'    => $request->fuel_type,
            'liters'       => $request->liters,
            'amount'       => $request->amount,
        ]);

        return redirect()->route('fuel_logs.index')->with('success', 'Fuel log recorded successfully.');
    }

    public function show(FuelLog $fuelLog)
    {
        return view('fuel_logs.show', compact('fuelLog'));
    }

    public function edit(FuelLog $fuelLog)
    {
        $vehicles = Vehicle::all();
        return view('fuel_logs.edit', compact('fuelLog', 'vehicles'));
    }

    public function update(Request $request, FuelLog $fuelLog)
    {
        $request->validate([
            'vehicle_id'   => 'required|exists:vehicles,id',
            'date_fueled'  => 'required|date',
            'fuel_type'    => 'required|string|max:255',
            'liters'       => 'required|numeric|min:0',
            'amount'       => 'required|numeric|min:0',
        ]);

        $fuelLog->update([
            'vehicle_id'   => $request->vehicle_id,
            'date_fueled'  => $request->date_fueled,
            'fuel_type'    => $request->fuel_type,
            'liters'       => $request->liters,
            'amount'       => $request->amount,
        ]);

        return redirect()->route('fuel_logs.index')->with('success', 'Fuel log updated successfully.');
    }

    public function destroy(FuelLog $fuelLog)
    {
        $fuelLog->delete();
        return redirect()->route('fuel_logs.index')->with('success', 'Fuel log deleted successfully.');
    }
}
