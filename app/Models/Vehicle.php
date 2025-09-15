<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_code',
        'brand',
        'model',
        'plate_number',
        'or_number',
        'or_date',
        'cr_date',
        'serial_number',
        'chassis_number',
        'engine_number',
        'insurance_policy_number',
        'insurance_date',
        'fuel_type',
        'vehicle_type',
        'department_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function generateVehicleCode($brand, $model)
    {
        $initials = strtoupper(substr($brand, 0, 1) . substr($model, 0, 1));
        $dateCode = now()->format('my');
        $baseCode = $initials . $dateCode;

        $code = $baseCode;
        $i = 1;

        while (self::where('vehicle_code', $code)->exists()) {
            $code = $baseCode . '-' . $i;
            $i++;
        }

        return $code;
    }

    public function getNameAttribute()
    {
        return $this->brand . ' ' . $this->model;
    }

    /**
     * Repairs relationship
     */
    public function repairs()
    {
        return $this->hasMany(MotorpoolRepair::class);
    }

    /**
     * Latest repair record for this vehicle
     */
    public function latestRepair()
    {
        return $this->hasOne(MotorpoolRepair::class)->latestOfMany();
    }

    /**
     * Computed property to indicate if the vehicle is currently under repair
     */
    public function getIsUnderRepairAttribute(): bool
    {
        $latest = $this->relationLoaded('latestRepair') ? $this->latestRepair : $this->latestRepair()->first();
        return $latest && $latest->status === 'under-repair';
    }

    /**
     * Display helper including status
     */
    public function getDisplayNameWithStatusAttribute(): string
    {
        $base = $this->vehicle_code . ' - ' . $this->brand . ' ' . $this->model;
        $dept = $this->department->department_code ?? 'No Department';
        return $base . ' (' . $dept . ')' . ($this->is_under_repair ? ' - Under Repair' : '');
    }
}
