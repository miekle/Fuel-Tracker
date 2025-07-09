<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'brand',
        'model',
        'plate_number',
        'orcr',
        'orcr_expiry',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class);
    }

    public function drivers()
    {
        return $this->hasMany(Driver::class, 'assigned_vehicle_id');
    }

    public function tripLogs()
    {
        return $this->hasMany(TripLog::class);
    }
}
