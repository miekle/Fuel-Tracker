<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotorpoolRepair extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'inspection_findings',
        'recommended_action',
        'action_taken',
        'status',
        'date_received',
        'estimated_completion_date',
        'date_of_release',
        'user_id',
    ];

    protected $casts = [
        'date_received' => 'datetime',
        'estimated_completion_date' => 'date',
        'date_of_release' => 'datetime',
    ];

    // Relationships
    public function vehicle() {
        return $this->belongsTo(Vehicle::class);
    }

    public function recorder() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
