<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->dropUnique('fuel_trip_logs_delivery_receipt_number_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->unique('delivery_receipt_number');
        });
    }
};
