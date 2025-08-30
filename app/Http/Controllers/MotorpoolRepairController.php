<?php

namespace App\Http\Controllers;

use App\Models\MotorpoolRepair;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MotorpoolRepairController extends Controller
{
    /**
     * Display a listing of the repairs.
     */
    public function index()
    {
        $repairs = MotorpoolRepair::with(['vehicle', 'user'])->latest()->paginate(10);
        return view('motorpool_repairs.index', compact('repairs'));
    }

    /**
     * Show the form for creating a new repair.
     */
    public function create()
    {
        $vehicles = Vehicle::all();
        $drivers = Driver::all();
        return view('motorpool_repairs.create', compact('vehicles', 'drivers'));
    }

    /**
     * Store a newly created repair in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'repair_date' => 'required|date',
            'release_date' => 'nullable|date|after_or_equal:repair_date',
            'remarks' => 'required|string|max:255',
            'estimated_completion' => 'nullable|date|after_or_equal:repair_date',
        ]);

        MotorpoolRepair::create([
            'vehicle_id' => $request->vehicle_id,
            'repair_date' => $request->repair_date,
            'release_date' => $request->release_date,
            'remarks' => $request->remarks,
            'estimated_completion' => $request->estimated_completion,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record added successfully.');
    }

    /**
     * Display the specified repair.
     */
    public function show(MotorpoolRepair $motorpoolRepair)
    {
        return view('motorpool_repairs.show', compact('motorpoolRepair'));
    }

    /**
     * Show the form for editing the specified repair.
     */
    public function edit(MotorpoolRepair $motorpoolRepair)
    {
        $vehicles = Vehicle::all();
        return view('motorpool_repairs.edit', compact('motorpoolRepair', 'vehicles'));
    }

    /**
     * Update the specified repair in storage.
     */
    public function update(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'repair_date' => 'required|date',
            'release_date' => 'nullable|date|after_or_equal:repair_date',
            'remarks' => 'required|string|max:255',
            'estimated_completion' => 'nullable|date|after_or_equal:repair_date',
        ]);

        $motorpoolRepair->update([
            'vehicle_id' => $request->vehicle_id,
            'repair_date' => $request->repair_date,
            'release_date' => $request->release_date,
            'remarks' => $request->remarks,
            'estimated_completion' => $request->estimated_completion,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record updated successfully.');
    }

    /**
     * Remove the specified repair from storage.
     */
    public function destroy(MotorpoolRepair $motorpoolRepair)
    {
        $motorpoolRepair->delete();
        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record deleted successfully.');
    }
}
