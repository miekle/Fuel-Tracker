<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $user = Auth::user();

        $request->validate([
            'brand' => 'required|string',
            'model' => 'required|string',
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'orcr' => 'required|string',
        ]);

        $code = Vehicle::generateVehicleCode($request->brand, $request->model);

        // Staff can only assign to their own department
        $departmentId = $user->hasRole('admin') ? $request->department_id : $user->assigned_department_id;

        Vehicle::create([
            'brand' => $request->brand,
            'model' => $request->model,
            'vehicle_code' => $code,
            'plate_number' => $request->plate_number,
            'orcr' => $request->orcr,
            'department_id' => $departmentId,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }
}