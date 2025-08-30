<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->string('vehicle_code')->unique();
            $table->string('plate_number')->unique();
            $table->string('or_number'); // Overwritable, no history needed
            $table->date('or_date');
            $table->date('cr_date')->nullable(); // Optional
            $table->string('serial_number');
            $table->string('chassis_number');
            $table->string('engine_number');
            $table->string('insurance_policy_number');
            $table->date('insurance_date');
            $table->enum('fuel_type', ['Gasoline', 'Diesel', 'Premix'])->default('Gasoline');
            $table->string('vehicle_type'); // e.g., Ambulance, SUV, Van, etc.

            // Department assignment
            $table->foreignId('department_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();
        });

        // For future: Service repair logs will be a separate table (e.g., vehicle_services)
        // linked by vehicle_id, so history can be preserved independently.
    }

    public function down(): void {
        Schema::dropIfExists('vehicles');
    }
};
