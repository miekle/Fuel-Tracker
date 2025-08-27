<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_order_number')->unique();
            $table->date('purchase_order_date');
            $table->string('supplier');
            $table->decimal('liters', 10, 2); // allows decimals for liters
            $table->string('fuel_type'); // can be Gasoline, Diesel, Premix, etc.
            $table->decimal('price_per_liter', 10, 2);
            $table->string('purpose')->nullable();
            $table->string('category')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
