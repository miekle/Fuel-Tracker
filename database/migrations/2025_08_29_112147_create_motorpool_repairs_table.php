<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('motorpool_repairs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('user_id'); // recorded by
            $table->text('issue_description');
            $table->enum('status', ['under-repair', 'released'])->default('under-repair');
            $table->dateTime('date_received');
            $table->date('estimated_completion_date')->nullable();
            $table->dateTime('date_of_release')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('motorpool_repairs');
    }
};
