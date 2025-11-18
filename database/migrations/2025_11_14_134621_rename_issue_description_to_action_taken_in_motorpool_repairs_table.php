<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Renames issue_description column to action_taken for better semantic clarity
     * Uses SQLite-compatible approach: create new table, copy data, drop old, rename
     */
    public function up(): void
    {
        // SQLite doesn't support ALTER TABLE RENAME COLUMN directly
        // So we need to recreate the table with the new column name
        Schema::create('motorpool_repairs_new', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('user_id'); // recorded by
            $table->text('action_taken'); // Renamed from issue_description
            $table->enum('status', ['under-repair', 'released'])->default('under-repair');
            $table->dateTime('date_received');
            $table->date('estimated_completion_date')->nullable();
            $table->dateTime('date_of_release')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Copy data from old table to new table
        DB::statement('
            INSERT INTO motorpool_repairs_new 
            (id, vehicle_id, user_id, action_taken, status, date_received, estimated_completion_date, date_of_release, created_at, updated_at)
            SELECT id, vehicle_id, user_id, issue_description, status, date_received, estimated_completion_date, date_of_release, created_at, updated_at
            FROM motorpool_repairs
        ');

        // Drop old table
        Schema::dropIfExists('motorpool_repairs');

        // Rename new table to original name
        Schema::rename('motorpool_repairs_new', 'motorpool_repairs');
    }

    /**
     * Reverse the migrations.
     * Reverts the column name back to issue_description
     */
    public function down(): void
    {
        // Recreate table with original column name
        Schema::create('motorpool_repairs_new', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('user_id'); // recorded by
            $table->text('issue_description'); // Reverted back
            $table->enum('status', ['under-repair', 'released'])->default('under-repair');
            $table->dateTime('date_received');
            $table->date('estimated_completion_date')->nullable();
            $table->dateTime('date_of_release')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Copy data back
        DB::statement('
            INSERT INTO motorpool_repairs_new 
            (id, vehicle_id, user_id, issue_description, status, date_received, estimated_completion_date, date_of_release, created_at, updated_at)
            SELECT id, vehicle_id, user_id, action_taken, status, date_received, estimated_completion_date, date_of_release, created_at, updated_at
            FROM motorpool_repairs
        ');

        // Drop current table
        Schema::dropIfExists('motorpool_repairs');

        // Rename back
        Schema::rename('motorpool_repairs_new', 'motorpool_repairs');
    }
};
