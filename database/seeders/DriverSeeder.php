<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $name = fake()->name();
            $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 4));
            $code = $initials . '-2025-00' . $i;

            Driver::create([
                'name' => $name,
                'driver_code' => $code,
                'assigned_vehicle_id' => rand(1, 5),
            ]);
        }
    }
}