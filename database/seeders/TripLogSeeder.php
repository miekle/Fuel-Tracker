<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\TripLog;
use Carbon\Carbon;

class TripLogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 10) as $i) {
            $depart = Carbon::today()->addHours(rand(6, 9));
            $return = (clone $depart)->addHours(rand(1, 3));

            TripLog::create([
                'ticket_number' => 'TT-2025-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'trip_date' => Carbon::today()->subDays(rand(1, 10)),
                'vehicle_id' => rand(1, 5),
                'driver_id' => rand(1, 5),
                'time_departed' => $depart,
                'time_returned' => $return,
                'place_visited' => fake()->city(),
                'fuel_type' => 'Diesel',
                'liters' => rand(10, 50),
                'amount' => rand(500, 3000),
                'status' => 'confirmed',
                'confirmed_by' => rand(1, 3),
            ]);
        }
    }
}
