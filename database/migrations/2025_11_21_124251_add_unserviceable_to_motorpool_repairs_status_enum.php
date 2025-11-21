<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the ENUM column to include 'unserviceable'
        DB::statement("ALTER TABLE `motorpool_repairs` MODIFY COLUMN `status` ENUM('under-repair', 'released', 'unserviceable') DEFAULT 'under-repair'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM values (without 'unserviceable')
        // First, update any 'unserviceable' records to 'under-repair'
        DB::table('motorpool_repairs')
            ->where('status', 'unserviceable')
            ->update(['status' => 'under-repair']);
        
        // Then modify the ENUM column back
        DB::statement("ALTER TABLE `motorpool_repairs` MODIFY COLUMN `status` ENUM('under-repair', 'released') DEFAULT 'under-repair'");
    }
};
