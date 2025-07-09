<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('trip_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // ex TT-2025-001
            $table->date('trip_date');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->time('time_departed');
            $table->time('time_returned');
            $table->string('place_visited');
            $table->string('fuel_type');
            $table->decimal('liters', 8, 2)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->enum('status', ['pending', 'confirmed'])->default('pending');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('trip_logs');
    }
};
