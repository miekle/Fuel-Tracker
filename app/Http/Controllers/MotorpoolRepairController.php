<?php

namespace App\Http\Controllers;

use App\Models\MotorpoolRepair;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MotorpoolRepairController extends Controller
{
    public function index()
    {
        $repairs = MotorpoolRepair::with(['vehicle', 'recorder'])->latest()->get();
        return view('motorpool_repairs.index', compact('repairs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        return view('motorpool_repairs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'issue_description' => 'required|string|max:255',
            'status' => 'required|in:under-repair,released',
            'date_received' => 'required|date',
            'estimated_completion_date' => 'nullable|date|after_or_equal:date_received',
            'date_of_release' => 'nullable|date|after_or_equal:date_received',
        ]);

        MotorpoolRepair::create([
            'vehicle_id' => $request->vehicle_id,
            'issue_description' => $request->issue_description,
            'status' => $request->status,
            'date_received' => $request->date_received,
            'estimated_completion_date' => $request->estimated_completion_date,
            'date_of_release' => $request->date_of_release,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record added successfully.');
    }

    public function edit(MotorpoolRepair $motorpoolRepair)
    {
        $vehicles = Vehicle::all();
        return view('motorpool_repairs.edit', compact('motorpoolRepair', 'vehicles'));
    }

    public function update(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'issue_description' => 'required|string|max:255',
            'status' => 'required|in:under-repair,released',
            'date_received' => 'required|date',
            'estimated_completion_date' => 'nullable|date|after_or_equal:date_received',
            'date_of_release' => 'nullable|date|after_or_equal:date_received',
        ]);

        $motorpoolRepair->update([
            'vehicle_id' => $request->vehicle_id,
            'issue_description' => $request->issue_description,
            'status' => $request->status,
            'date_received' => $request->date_received,
            'estimated_completion_date' => $request->estimated_completion_date,
            'date_of_release' => $request->date_of_release,
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record updated successfully.');
    }

    public function destroy(MotorpoolRepair $motorpoolRepair)
    {
        $motorpoolRepair->delete();
        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record deleted successfully.');
    }
}
