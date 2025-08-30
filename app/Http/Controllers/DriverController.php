<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Department;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $drivers = Driver::with(['department', 'assignedVehicle'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->where('department_id', $user->assigned_department_id);
            })
            ->latest()
            ->get();

        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            $departments = Department::all();
        } elseif ($user->hasRole('staff')) {
            $departments = Department::where('id', $user->assigned_department_id)->get();
        } else {
            abort(403);
        }

        $vehicles = Vehicle::all();

        return view('drivers.create', compact('departments', 'vehicles'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'driver_code'     => 'required|string|unique:drivers,driver_code',
            'employee_number' => 'required|string|unique:drivers,employee_number',
            'license_number'  => 'required|string|unique:drivers,license_number',
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'employment_date' => 'required|date',
            'department_id'   => $user->hasRole('admin') ? 'required|exists:departments,id' : 'nullable',
        ]);

        $departmentId = $user->hasRole('staff')
            ? $user->assigned_department_id
            : $request->department_id;

        Driver::create([
            'driver_code'     => $request->driver_code,
            'employee_number' => $request->employee_number,
            'license_number'  => $request->license_number,
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'employment_date' => $request->employment_date,
            'department_id'   => $departmentId,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully!');
    }

    public function edit(Driver $driver)
    {
        $user = Auth::user();

        if ($user->hasRole('staff') && $driver->department_id != $user->assigned_department_id) {
            abort(403);
        }

        $departments = $user->hasRole('admin')
            ? Department::all()
            : Department::where('id', $user->assigned_department_id)->get();

        $vehicles = Vehicle::all();

        return view('drivers.edit', compact('driver', 'departments', 'vehicles'));
    }

    public function update(Request $request, Driver $driver)
    {
        $user = Auth::user();

        if ($user->hasRole('staff') && $driver->department_id != $user->assigned_department_id) {
            abort(403);
        }

        $request->validate([
            'driver_code'     => 'required|string|unique:drivers,driver_code,' . $driver->id,
            'employee_number' => 'required|string|unique:drivers,employee_number,' . $driver->id,
            'license_number'  => 'required|string|unique:drivers,license_number,' . $driver->id,
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'employment_date' => 'required|date',
            'department_id'   => $user->hasRole('admin') ? 'required|exists:departments,id' : 'nullable',
        ]);

        $departmentId = $user->hasRole('staff')
            ? $user->assigned_department_id
            : $request->department_id;

        $driver->update([
            'driver_code'     => $request->driver_code,
            'employee_number' => $request->employee_number,
            'license_number'  => $request->license_number,
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'employment_date' => $request->employment_date,
            'department_id'   => $departmentId,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully!');
    }
}
