<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_number',
        'purchase_order_date',
        'supplier',
        'liters',
        'remaining_liters',
        'fuel_type',
        'price_per_liter',
        'purpose',
        'category',
        'remarks',
    ];

    protected $casts = [
        'purchase_order_date' => 'date',
        'liters'             => 'decimal:2',
        'remaining_liters'   => 'decimal:2',
        'price_per_liter'    => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (PurchaseOrder $po) {
            if (is_null($po->remaining_liters)) {
                $po->remaining_liters = $po->liters;
            }
        });
    }

    public function decrementRemainingLiters(float $amount): void
    {
        // Prevent negative values
        $newValue = max(0, (float)$this->remaining_liters - $amount);
        $this->update(['remaining_liters' => $newValue]);
    }

    public function incrementRemainingLiters(float $amount): void
    {
        $this->update(['remaining_liters' => (float)$this->remaining_liters + $amount]);
    }

    public function getRemainingLitersSafeAttribute(): float
    {
        return (float)($this->remaining_liters ?? $this->liters ?? 0);
    }
}
