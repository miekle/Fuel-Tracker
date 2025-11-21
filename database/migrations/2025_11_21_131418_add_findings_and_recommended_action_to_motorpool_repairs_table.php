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
        Schema::table('motorpool_repairs', function (Blueprint $table) {
            $table->text('inspection_findings')->nullable()->after('vehicle_id');
            $table->text('recommended_action')->nullable()->after('inspection_findings');
        });

        DB::statement('UPDATE motorpool_repairs SET inspection_findings = action_taken WHERE inspection_findings IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('motorpool_repairs', function (Blueprint $table) {
            $table->dropColumn(['inspection_findings', 'recommended_action']);
        });
    }
};
