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
        'orcr',
        'department_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function generateVehicleCode($brand, $model)
    {
        $initials = strtoupper(substr($brand, 0, 1) . substr($model, 0, 1));
        $dateCode = now()->format('my'); // e.g., 0725 for July 2025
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
}
