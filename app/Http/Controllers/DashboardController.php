<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\FuelTripLog;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('motorpool')) {
            return redirect()->route('motorpool_repairs.index');
        }

        $fuelLogsQuery = FuelTripLog::query()->with(['vehicle', 'driver', 'recorder']);

        if ($user->role === 'staff') {
            $fuelLogsQuery->whereHas('recorder', function ($query) use ($user) {
                $query->where('assigned_department_id', $user->assigned_department_id);
            });
        }

        $totalVehicles = Vehicle::count(); // Optional: filter if needed later
        $totalDrivers = Driver::count();   // Optional: filter if needed later

        $totalTripLogs = (clone $fuelLogsQuery)->count();
        $pendingTrips = (clone $fuelLogsQuery)->where('status', 'pending')->count();
        $recentTrips = (clone $fuelLogsQuery)->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalVehicles',
            'totalDrivers',
            'totalTripLogs',
            'pendingTrips',
            'recentTrips'
        ));
    }
}
