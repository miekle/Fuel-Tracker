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
        Schema::create('vehicle_fuel_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('fuel_type', 20);
            $table->timestamps();

            $table->unique(['vehicle_id', 'fuel_type']);
        });

        $vehicles = DB::table('vehicles')->select('id', 'fuel_type')->get();

        foreach ($vehicles as $vehicle) {
            if (!empty($vehicle->fuel_type)) {
                DB::table('vehicle_fuel_types')->insert([
                    'vehicle_id' => $vehicle->id,
                    'fuel_type' => strtolower($vehicle->fuel_type),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'fuel_type')) {
                $table->dropColumn('fuel_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('fuel_type', 50)->nullable();
        });

        $vehicleFuelTypes = DB::table('vehicle_fuel_types')
            ->select('vehicle_id', 'fuel_type')
            ->orderBy('created_at')
            ->get()
            ->groupBy('vehicle_id');

        foreach ($vehicleFuelTypes as $vehicleId => $types) {
            DB::table('vehicles')
                ->where('id', $vehicleId)
                ->update(['fuel_type' => $types->first()->fuel_type]);
        }

        Schema::dropIfExists('vehicle_fuel_types');
    }
};
