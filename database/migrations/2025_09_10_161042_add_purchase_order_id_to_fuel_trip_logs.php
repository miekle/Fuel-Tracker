<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_id')->nullable()->after('delivery_receipt_number');
            $table->foreign('purchase_order_id')
                  ->references('id')
                  ->on('purchase_orders')
                  ->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_id']);
            $table->dropColumn('purchase_order_id');
        });
    }
};