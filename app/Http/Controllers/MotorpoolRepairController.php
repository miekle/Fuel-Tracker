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
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can add repair records.');
        }
        
        $vehicles = Vehicle::all();
        return view('motorpool_repairs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can add repair records.');
        }
        
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'issue_description' => 'required|string|max:255',
            'date_received' => 'required|date',
            'estimated_completion_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->date_received) {
                        // Extract date part from datetime-local field
                        $dateReceived = date('Y-m-d', strtotime($request->date_received));
                        $estimatedDate = date('Y-m-d', strtotime($value));
                        
                        if ($estimatedDate < $dateReceived) {
                            $fail('The estimated completion date must be on or after the date received.');
                        }
                    }
                },
            ],
        ]);

        MotorpoolRepair::create([
            'vehicle_id' => $request->vehicle_id,
            'issue_description' => $request->issue_description,
            'status' => 'under-repair', // Default status when creating
            'date_received' => $request->date_received,
            'estimated_completion_date' => $request->estimated_completion_date,
            'date_of_release' => null, // Will be set later when released
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record added successfully.');
    }

    public function edit(MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can edit repair records.');
        }
        
        $vehicles = Vehicle::all();
        return view('motorpool_repairs.edit', compact('motorpoolRepair', 'vehicles'));
    }

    public function update(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can update repair records.');
        }
        
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'issue_description' => 'required|string|max:255',
            'status' => 'required|in:under-repair,released',
            'date_received' => 'required|date',
            'estimated_completion_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->date_received) {
                        // Extract date part from datetime-local field
                        $dateReceived = date('Y-m-d', strtotime($request->date_received));
                        $estimatedDate = date('Y-m-d', strtotime($value));
                        
                        if ($estimatedDate < $dateReceived) {
                            $fail('The estimated completion date must be on or after the date received.');
                        }
                    }
                },
            ],
            'date_of_release' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->date_received) {
                        // Extract date part from datetime-local field
                        $dateReceived = date('Y-m-d', strtotime($request->date_received));
                        $releaseDate = date('Y-m-d', strtotime($value));
                        
                        if ($releaseDate < $dateReceived) {
                            $fail('The date of release must be on or after the date received.');
                        }
                    }
                },
            ],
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

    public function updateStatus(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can update repair status.');
        }
        
        $request->validate([
            'status' => 'required|in:under-repair,released',
            'date_of_release' => 'nullable|date',
        ]);

        $motorpoolRepair->update([
            'status' => $request->status,
            'date_of_release' => $request->status === 'released' ? $request->date_of_release : null,
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair status updated successfully.');
    }

    public function destroy(MotorpoolRepair $motorpoolRepair)
    {
        $motorpoolRepair->delete();
        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record deleted successfully.');
    }
}
