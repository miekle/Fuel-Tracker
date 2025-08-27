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
        'fuel_type',
        'price_per_liter',
        'purpose',
        'category',
        'remarks',
    ];

    protected $casts = [
        'purchase_order_date' => 'date',
        'liters'             => 'decimal:2',
        'price_per_liter'    => 'decimal:2',
    ];
}
