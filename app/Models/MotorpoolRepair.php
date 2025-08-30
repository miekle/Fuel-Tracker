<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotorpoolRepair extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'repair_date',
        'release_date',
        'remarks',
        'estimated_completion',
        'user_id',
    ];

    protected $dates = [
        'repair_date',
        'release_date',
        'estimated_completion',
    ];

    /**
     * Relationships
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
