<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('vehicle')->get();
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        return view('drivers.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'driver_code' => 'required|unique:drivers,driver_code',
            'name' => 'required|string|max:255',
            'assigned_vehicle_id' => 'nullable|exists:vehicles,id',
        ]);

        Driver::create($request->all());

        return redirect()->route('drivers.index')->with('success', 'Driver created successfully.');
    }

    public function show(Driver $driver)
    {
        return view('drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        $vehicles = Vehicle::all();
        return view('drivers.edit', compact('driver', 'vehicles'));
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'driver_code' => 'required|unique:drivers,driver_code,' . $driver->id,
            'name' => 'required|string|max:255',
            'assigned_vehicle_id' => 'nullable|exists:vehicles,id',
        ]);

        $driver->update($request->all());

        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver deleted successfully.');
    }
}
