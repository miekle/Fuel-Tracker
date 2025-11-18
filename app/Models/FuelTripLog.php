<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelTripLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_ticket_number',
        'delivery_receipt_number',
        'purchase_order_id',
        'purchase_order_allocation_id',
        'vehicle_id',
        'driver_id',
        'recorded_by',
        'time_departed',
        'time_returned',
        'start_odometer',
        'end_odometer',
        'liters',       // renamed from 'liters' to be clearer
        'amount',
        'fuel_type',
        'place_visited',
        'purpose',
        'destination',
        'date_fueled',
        'status',
        'remarks',
        'department_id',
    ];

    /**
     * Relationships
     */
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

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function purchaseOrderAllocation()
    {
        return $this->belongsTo(PurchaseOrderAllocation::class);
    }

}
