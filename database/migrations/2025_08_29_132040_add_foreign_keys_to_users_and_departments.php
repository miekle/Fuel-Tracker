<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Add FK for users.assigned_department_id
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('assigned_department_id')
                  ->references('id')
                  ->on('departments')
                  ->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['assigned_department_id']);
        });
    }
};
