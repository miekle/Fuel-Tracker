<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Department;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('department')->get();
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('drivers.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'employment_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        $code = Driver::generateDriverCode(
            $request->first_name,
            $request->last_name,
            $request->employment_date
        );

        Driver::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'employment_date' => $request->employment_date,
            'department_id' => $request->department_id,
            'driver_code' => $code,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully!');
    }
}