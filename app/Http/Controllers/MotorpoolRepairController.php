<?php

namespace App\Http\Controllers;

use App\Models\MotorpoolRepair;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MotorpoolRepairController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $allowedStatuses = ['under-repair', 'released', 'unserviceable'];
        $status = $request->query('status', 'under-repair');

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'under-repair';
        }

        $baseQuery = MotorpoolRepair::with(['vehicle.department', 'vehicle.fuelTypes', 'recorder'])
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->whereHas('vehicle', function ($vehicleQuery) use ($user) {
                    $vehicleQuery->where('department_id', $user->assigned_department_id);
                });
            });

        $repairs = (clone $baseQuery)
            ->where('status', $status)
            ->latest()
            ->get();

        $statusCounts = [];
        foreach ($allowedStatuses as $state) {
            $statusCounts[$state] = (clone $baseQuery)->where('status', $state)->count();
        }

        return view('motorpool_repairs.index', [
            'repairs' => $repairs,
            'status' => $status,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function create()
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can add repair records.');
        }
        
        $vehicles = Vehicle::with(['latestRepair', 'fuelTypes'])->get();
        return view('motorpool_repairs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can add repair records.');
        }
        
        $alreadyCompleted = (bool) $request->boolean('already_completed');

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'inspection_findings' => 'required|string',
            'recommended_action' => 'required|string',
            'date_received' => 'required|date',
            'estimated_completion_date' => [
                $alreadyCompleted ? 'nullable' : 'required',
                'date',
                function ($attribute, $value, $fail) use ($request, $alreadyCompleted) {
                    if (!$alreadyCompleted && $value && $request->date_received) {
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
                function ($attribute, $value, $fail) use ($request, $alreadyCompleted) {
                    if ($alreadyCompleted) {
                        $dateOfRelease = $value ? strtotime($value) : null;
                        if ($dateOfRelease && $request->date_received) {
                            $dateReceived = strtotime($request->date_received);
                            if ($dateOfRelease < $dateReceived) {
                                $fail('The date of release must be on or after the date received.');
                            }
                        }
                    }
                },
            ],
        ]);

        $attributes = [
            'vehicle_id' => $request->vehicle_id,
            'inspection_findings' => $request->inspection_findings,
            'recommended_action' => $alreadyCompleted ? null : $request->recommended_action,
            'action_taken' => $alreadyCompleted ? $request->recommended_action : null,
            'status' => $alreadyCompleted ? 'released' : 'under-repair',
            'date_received' => $request->date_received,
            'estimated_completion_date' => $alreadyCompleted ? null : $request->estimated_completion_date,
            'date_of_release' => $alreadyCompleted
                ? ($request->date_of_release ? Carbon::parse($request->date_of_release) : now())
                : null,
            'user_id' => Auth::id(),
        ];

        MotorpoolRepair::create($attributes);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record added successfully.');
    }

    public function edit(MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can edit repair records.');
        }

        if ($motorpoolRepair->status !== 'under-repair') {
            abort(403, 'Only repairs that are currently under repair can be edited.');
        }
        
        $vehicles = Vehicle::with(['latestRepair', 'fuelTypes'])->get();
        return view('motorpool_repairs.edit', compact('motorpoolRepair', 'vehicles'));
    }

    public function update(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can update repair records.');
        }

        if ($motorpoolRepair->status !== 'under-repair') {
            abort(403, 'Only repairs that are currently under repair can be updated.');
        }
        
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'inspection_findings' => 'required|string',
            'recommended_action' => 'required|string',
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

        $motorpoolRepair->update([
            'vehicle_id' => $request->vehicle_id,
            'inspection_findings' => $request->inspection_findings,
            'recommended_action' => $request->recommended_action,
            'date_received' => $request->date_received,
            'estimated_completion_date' => $request->estimated_completion_date,
        ]);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record updated successfully.');
    }

    public function updateStatus(Request $request, MotorpoolRepair $motorpoolRepair)
    {
        if (!Auth::user()->hasRole('motorpool')) {
            abort(403, 'Only motorpool users can update repair status.');
        }

        if ($motorpoolRepair->status === 'released') {
            return back()->withErrors(['status' => 'Released repairs can no longer be updated.']);
        }
        
        $request->validate([
            'status' => 'required|in:under-repair,released,unserviceable',
            'date_of_release' => 'nullable|date',
            'action_taken' => 'nullable|string',
        ]);

        $data = [
            'status' => $request->status,
        ];

        if ($request->status === 'released') {
            $actionTaken = $request->action_taken ?: $motorpoolRepair->action_taken ?: $motorpoolRepair->recommended_action;
            $data['action_taken'] = $actionTaken;
            $data['date_of_release'] = $request->date_of_release
                ? Carbon::parse($request->date_of_release)
                : now();
        } else {
            $data['date_of_release'] = null;
        }

        $motorpoolRepair->update($data);

        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair status updated successfully.');
    }

    public function destroy(MotorpoolRepair $motorpoolRepair)
    {
        $motorpoolRepair->delete();
        return redirect()->route('motorpool_repairs.index')->with('success', 'Repair record deleted successfully.');
    }
}
