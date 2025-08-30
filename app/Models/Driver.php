<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_code',
        'employee_number',
        'license_number',
        'first_name',
        'last_name',
        'employment_date',
        'department_id',
        'assigned_vehicle_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedVehicle()
    {
        return $this->belongsTo(Vehicle::class, 'assigned_vehicle_id');
    }

    public function tripLogs()
    {
        return $this->hasMany(TripLog::class);
    }

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
