<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $drivers = Driver::with('department')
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

        return view('drivers.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'employment_date' => 'required|date',
        ]);

        $departmentId = $user->hasRole('staff') ? $user->assigned_department_id : $request->department_id;

        $code = Driver::generateDriverCode(
            $request->first_name,
            $request->last_name,
            $request->employment_date
        );

        Driver::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'employment_date' => $request->employment_date,
            'department_id' => $departmentId,
            'driver_code' => $code,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully!');
    }
}
