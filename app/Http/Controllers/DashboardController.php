<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\TripLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers     = User::count();
        $totalVehicles  = Vehicle::count();
        $totalDrivers   = Driver::count();
        $totalFuelLogs  = FuelLog::count();
        $totalTripLogs  = TripLog::count();
        $totalDepartments = Department::count();

        $recentTrips = TripLog::with(['vehicle', 'driver'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalVehicles',
            'totalDrivers',
            'totalFuelLogs',
            'totalTripLogs',
            'totalDepartments',
            'recentTrips'
        ));
    }
}
