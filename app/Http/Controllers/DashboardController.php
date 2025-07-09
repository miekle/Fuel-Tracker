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

        // Filter fuel logs by department if role is 'staff'
        $fuelLogsQuery = FuelTripLog::query();

        if ($user->role === 'staff') {
            $fuelLogsQuery->whereHas('driver', function ($query) use ($user) {
                $query->where('department_id', $user->assigned_department_id);
            });
        }

        $totalVehicles = Vehicle::count(); // You can optionally filter this by department too
        $totalDrivers = Driver::count();   // You can optionally filter this by department too

        $totalTripLogs = $fuelLogsQuery->count();

        $pendingTrips = (clone $fuelLogsQuery)->where('status', 'pending')->count();

        $recentTrips = (clone $fuelLogsQuery)->latest()->take(5)->with(['vehicle', 'driver'])->get();

        return view('dashboard', compact(
            'totalVehicles',
            'totalDrivers',
            'totalTripLogs',
            'pendingTrips',
            'recentTrips'
        ));
    }
}
