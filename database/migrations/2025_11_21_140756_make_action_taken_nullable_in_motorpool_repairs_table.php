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
        // Make action_taken nullable since it's only required when repair is released/completed
        DB::statement('ALTER TABLE `motorpool_repairs` MODIFY COLUMN `action_taken` TEXT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to NOT NULL (set empty string for any null values first)
        DB::statement('UPDATE `motorpool_repairs` SET `action_taken` = "" WHERE `action_taken` IS NULL');
        DB::statement('ALTER TABLE `motorpool_repairs` MODIFY COLUMN `action_taken` TEXT NOT NULL');
    }
};
