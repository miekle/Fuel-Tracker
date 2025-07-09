<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelTripLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_ticket_number', 'vehicle_id', 'driver_id', 'recorded_by',
        'time_departed', 'time_returned', 'liters', 'amount', 'fuel_type',
        'place_visited', 'date_fueled', 'status'
    ];

    public static function generateTripTicketNumber()
    {
        $date = now()->format('md');
        $prefix = 'TT-' . $date . '-';
        $count = self::whereDate('created_at', now()->toDateString())->count() + 1;
        return $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
