<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Department;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['department', 'latestRepair'])->latest()->get();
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
            'brand'                   => 'required|string|max:100',
            'model'                   => 'required|string|max:100',
            'plate_number'            => 'required|string|unique:vehicles,plate_number',
            'or_number'               => 'required|string|max:50',
            'or_date'                 => 'required|date',
            'cr_date'                 => 'nullable|date',
            'serial_number'           => 'required|string|max:100',
            'chassis_number'          => 'required|string|max:100',
            'engine_number'           => 'required|string|max:100',
            'insurance_policy_number' => 'required|string|max:100',
            'insurance_date'          => 'required|date',
            'fuel_types'              => 'required|array|min:1|max:2',
            'fuel_types.*'            => 'required|string|in:gasoline,diesel',
            'vehicle_type'            => 'required|string|max:100',
            'department_id'           => 'nullable|exists:departments,id',
        ]);

        // Generate vehicle code
        $code = Vehicle::generateVehicleCode($request->brand, $request->model);

        $vehicle = Vehicle::create([
            'vehicle_code'            => $code,
            'brand'                   => $request->brand,
            'model'                   => $request->model,
            'plate_number'            => $request->plate_number,
            'or_number'               => $request->or_number,
            'or_date'                 => $request->or_date,
            'cr_date'                 => $request->cr_date,
            'serial_number'           => $request->serial_number,
            'chassis_number'          => $request->chassis_number,
            'engine_number'           => $request->engine_number,
            'insurance_policy_number' => $request->insurance_policy_number,
            'insurance_date'          => $request->insurance_date,
            'vehicle_type'            => $request->vehicle_type,
            'department_id'           => $request->department_id, // can be null
        ]);

        $vehicle->fuelTypes()->createMany(
            collect($request->fuel_types)
                ->unique()
                ->map(fn ($type) => ['fuel_type' => strtolower($type)])
                ->values()
                ->toArray()
        );

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }
}
