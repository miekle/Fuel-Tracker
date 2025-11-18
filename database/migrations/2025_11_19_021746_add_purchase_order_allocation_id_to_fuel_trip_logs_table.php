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
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_allocation_id')->nullable()->after('purchase_order_id');
            $table->foreign('purchase_order_allocation_id')
                ->references('id')
                ->on('purchase_order_allocations')
                ->nullOnDelete();
        });

        $logs = DB::table('fuel_trip_logs')
            ->whereNull('purchase_order_allocation_id')
            ->whereNotNull('purchase_order_id')
            ->select('id', 'purchase_order_id', 'fuel_type')
            ->get();

        foreach ($logs as $log) {
            $allocationId = DB::table('purchase_order_allocations')
                ->where('purchase_order_id', $log->purchase_order_id)
                ->where('fuel_type', $log->fuel_type)
                ->orderBy('id')
                ->value('id');

            if ($allocationId) {
                DB::table('fuel_trip_logs')
                    ->where('id', $log->id)
                    ->update(['purchase_order_allocation_id' => $allocationId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_trip_logs', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_allocation_id']);
            $table->dropColumn('purchase_order_allocation_id');
        });
    }
};
