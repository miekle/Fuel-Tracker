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
            'brand' => 'required|string',
            'model' => 'required|string',
            'plate_number' => 'required|string',
            'orcr' => 'required|string',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $code = Vehicle::generateVehicleCode($request->brand, $request->model);

        Vehicle::create([
            'brand' => $request->brand,
            'model' => $request->model,
            'vehicle_code' => $code,
            'plate_number' => $request->plate_number,
            'orcr' => $request->orcr,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }
}
