<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'fuel_type',
        'liters',
        'remaining_liters',
        'price_per_liter',
    ];

    protected $casts = [
        'liters' => 'decimal:2',
        'remaining_liters' => 'decimal:2',
        'price_per_liter' => 'decimal:2',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function decrementRemainingLiters(float $amount): void
    {
        $newValue = max(0, (float)$this->remaining_liters - $amount);
        $this->update(['remaining_liters' => $newValue]);

        $this->purchaseOrder?->syncRemainingLitersFromAllocations();
    }

    public function incrementRemainingLiters(float $amount): void
    {
        $this->update(['remaining_liters' => (float)$this->remaining_liters + $amount]);
        $this->purchaseOrder?->syncRemainingLitersFromAllocations();
    }

    public function getRemainingLitersSafeAttribute(): float
    {
        return (float)($this->remaining_liters ?? $this->liters ?? 0);
    }
}

