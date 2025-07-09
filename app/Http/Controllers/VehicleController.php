<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Department;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('department')->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('vehicles.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'plate_number'  => 'required|string|max:255|unique:vehicles,plate_number',
            'orcr'          => 'nullable|string|max:255',
            'orcr_expiry'   => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        Vehicle::create([
            'brand'         => $request->brand,
            'model'         => $request->model,
            'plate_number'  => $request->plate_number,
            'orcr'          => $request->orcr,
            'orcr_expiry'   => $request->orcr_expiry,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $departments = Department::all();
        return view('vehicles.edit', compact('vehicle', 'departments'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'plate_number'  => 'required|string|max:255|unique:vehicles,plate_number,' . $vehicle->id,
            'orcr'          => 'nullable|string|max:255',
            'orcr_expiry'   => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        $vehicle->update([
            'brand'         => $request->brand,
            'model'         => $request->model,
            'plate_number'  => $request->plate_number,
            'orcr'          => $request->orcr,
            'orcr_expiry'   => $request->orcr_expiry,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }
}
