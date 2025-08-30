<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('department_code')->unique();
            $table->string('name');
            $table->string('department_head_name')->nullable(); // store name manually
            $table->string('admin_name')->nullable(); // store name manually
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('departments');
    }
};
