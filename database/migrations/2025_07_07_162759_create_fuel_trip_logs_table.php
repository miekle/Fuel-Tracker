<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fuel_trip_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')
                ->on('departments')
                ->onDelete('set null');

            $table->string('trip_ticket_number')->unique();
            $table->string('delivery_receipt_number')->unique();

            $table->unsignedBigInteger('vehicle_id');
            $table->foreign('vehicle_id')
                ->references('id')
                ->on('vehicles')
                ->onDelete('cascade');

            $table->unsignedBigInteger('driver_id');
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')
                ->onDelete('cascade');

            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->foreign('recorded_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

            $table->time('time_departed');
            $table->time('time_returned');
            $table->decimal('liters', 8, 2);
            $table->decimal('amount', 10, 2);
            $table->enum('fuel_type', ['diesel', 'gasoline']);
            $table->string('place_visited');
            $table->date('date_fueled');

            $table->enum('status', ['pending', 'cancelled', 'confirmed'])->default('pending');
            $table->string('remarks', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('fuel_trip_logs');
    }
};
