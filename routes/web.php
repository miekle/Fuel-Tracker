<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelTripLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\MotorpoolRepairController;

Route::redirect('/', '/dashboard');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'edit', 'update', 'destroy']);
    });

    Route::middleware('role:admin|staff|accountant')->group(function () {
        // Departments
        Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::middleware('role:admin')->group(function () {
            Route::get('departments/create', [DepartmentController::class, 'create'])->name('departments.create');
            Route::post('departments', [DepartmentController::class, 'store'])->name('departments.store');

            Route::get('departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
            Route::put('departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        });

        // Vehicles
        Route::get('vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::middleware('role:accountant')->group(function () {
            Route::get('vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
            Route::post('vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        });

        // Drivers
        Route::get('drivers', [DriverController::class, 'index'])->name('drivers.index');
        Route::middleware('role:admin|staff')->group(function () {
            Route::get('drivers/create', [DriverController::class, 'create'])->name('drivers.create');
            Route::post('drivers', [DriverController::class, 'store'])->name('drivers.store');
        });

        // Purchase Orders
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase_orders.index');
        Route::middleware('role:admin|staff')->group(function () {
            Route::get('purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('purchase_orders.create');
            Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase_orders.store');
            Route::get('purchase-orders/{purchaseOrder}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase_orders.edit');
            Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('purchase_orders.update');
        });
        Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])
            ->middleware('role:admin')
            ->name('purchase_orders.destroy');

        // Fuel Trip Logs
        Route::get('fuel-trip-logs', [FuelTripLogController::class, 'index'])->name('fuel_trip_logs.index');
        Route::get('fuel-trip-logs/export/pdf', [FuelTripLogController::class, 'exportPDF'])->name('fuel_trip_logs.export_pdf');
        Route::post('fuel-trip-logs/export-by-date', [FuelTripLogController::class, 'exportByDate'])->name('fuel_trip_logs.exportByDate');
        Route::post('fuel-trip-logs/export-selected', [FuelTripLogController::class, 'exportSelectedPDF'])->name('fuel_trip_logs.export_selected');

        Route::middleware('role:staff')->group(function () {
            Route::get('fuel-trip-logs/create', [FuelTripLogController::class, 'create'])->name('fuel_trip_logs.create');
            Route::post('fuel-trip-logs', [FuelTripLogController::class, 'store'])->name('fuel_trip_logs.store');
            Route::get('fuel-trip-logs/{log}/edit', [FuelTripLogController::class, 'edit'])->name('fuel_trip_logs.edit');
            Route::put('fuel-trip-logs/{log}', [FuelTripLogController::class, 'update'])->name('fuel_trip_logs.update');
        });

        Route::middleware('role:accountant')->group(function () {
            Route::put('fuel-trip-logs/{log}/edit-status', [FuelTripLogController::class, 'updateStatus'])->name('fuel_trip_logs.updateStatus');
        });
    });

    // Motorpool Repairs
    Route::get('motorpool-repairs', [MotorpoolRepairController::class, 'index'])->name('motorpool_repairs.index');
    Route::middleware('role:motorpool|admin')->group(function () {
        Route::get('motorpool-repairs/create', [MotorpoolRepairController::class, 'create'])->name('motorpool_repairs.create');
        Route::post('motorpool-repairs', [MotorpoolRepairController::class, 'store'])->name('motorpool_repairs.store');
        Route::get('motorpool-repairs/{motorpoolRepair}/edit', [MotorpoolRepairController::class, 'edit'])->name('motorpool_repairs.edit');
        Route::put('motorpool-repairs/{motorpoolRepair}', [MotorpoolRepairController::class, 'update'])->name('motorpool_repairs.update');
        Route::put('motorpool-repairs/{motorpoolRepair}/update-status', [MotorpoolRepairController::class, 'updateStatus'])->name('motorpool_repairs.updateStatus');
        Route::delete('motorpool-repairs/{motorpoolRepair}', [MotorpoolRepairController::class, 'destroy'])->name('motorpool_repairs.destroy');
    });
});
