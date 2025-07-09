<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FuelLog;
use Carbon\Carbon;

class FuelLogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 10) as $i) {
            FuelLog::create([
                'vehicle_id' => rand(1, 5),
                'recorded_by' => rand(1, 3),
                'date_fueled' => Carbon::now()->subDays(rand(1, 30)),
                'fuel_type' => 'Diesel',
                'liters' => rand(10, 50),
                'amount' => rand(500, 3000),
            ]);
        }
    }
}