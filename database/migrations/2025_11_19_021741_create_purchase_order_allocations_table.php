<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_order_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->string('fuel_type', 50);
            $table->decimal('liters', 12, 2);
            $table->decimal('remaining_liters', 12, 2);
            $table->decimal('price_per_liter', 12, 2);
            $table->timestamps();

            $table->foreign('purchase_order_id')
                ->references('id')
                ->on('purchase_orders')
                ->cascadeOnDelete();
        });

        // Seed existing purchase orders into allocation table
        $purchaseOrders = DB::table('purchase_orders')->select(
            'id',
            'fuel_type',
            'liters',
            'remaining_liters',
            'price_per_liter'
        )->get();

        foreach ($purchaseOrders as $po) {
            DB::table('purchase_order_allocations')->insert([
                'purchase_order_id' => $po->id,
                'fuel_type' => $po->fuel_type ?? 'unspecified',
                'liters' => $po->liters ?? 0,
                'remaining_liters' => $po->remaining_liters ?? $po->liters ?? 0,
                'price_per_liter' => $po->price_per_liter ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_allocations');
    }
};
