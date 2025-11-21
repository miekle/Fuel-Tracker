<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleFuelType extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'fuel_type',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}

