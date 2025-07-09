<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_code',
        'first_name',
        'last_name',
        'assigned_vehicle_id',
        'employment_date',
        'department_id',
    ];

    public function assignedVehicle()
    {
        return $this->belongsTo(Vehicle::class, 'assigned_vehicle_id');
    }

    public function tripLogs()
    {
        return $this->hasMany(TripLog::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function generateDriverCode($firstName, $lastName, $employmentDate)
    {
        $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
        $date = Carbon::parse($employmentDate);
        $codeBase = 'D' . $initials . $date->format('my');

        $code = $codeBase;
        $i = 1;
        while (self::where('driver_code', $code)->exists()) {
            $code = $codeBase . '-' . $i;
            $i++;
        }
        return $code;
    }

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
