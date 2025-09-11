<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->decimal('remaining_liters', 12, 2)->nullable()->after('liters');
        });

        // Initialize remaining_liters to current liters where null
        DB::table('purchase_orders')
            ->whereNull('remaining_liters')
            ->update(['remaining_liters' => DB::raw('liters')]);
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('remaining_liters');
        });
    }
};


