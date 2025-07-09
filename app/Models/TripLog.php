<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'trip_date',
        'vehicle_id',
        'driver_id',
        'time_departed',
        'time_returned',
        'place_visited',
        'fuel_type',
        'liters',
        'amount',
        'status',
        'confirmed_by',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
