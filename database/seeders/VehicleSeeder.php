<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Vehicle;
use Carbon\Carbon;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['Toyota', 'Honda', 'Isuzu', 'Ford'];
        $models = ['Hilux', 'Civic', 'D-Max', 'Ranger'];

        for ($i = 1; $i <= 5; $i++) {
            Vehicle::create([
                'department_id' => rand(1, 4),
                'brand' => $brands[array_rand($brands)],
                'model' => $models[array_rand($models)],
                'plate_number' => 'ABC-' . rand(100, 999),
                'orcr' => 'ORCR' . rand(10000, 99999),
                'orcr_expiry' => Carbon::now()->addMonths(rand(1, 12)),
            ]);
        }
    }
}