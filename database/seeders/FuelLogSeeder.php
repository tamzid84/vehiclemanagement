<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FuelLog;
use App\Models\Vehicle;

class FuelLogSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {

            for ($i = 0; $i < 5; $i++) {

                $liters = rand(20, 80);
                $price = 110;

                FuelLog::create([
                    'vehicle_id' => $vehicle->id,
                    'date' => now()->subDays(rand(1, 30)),
                    'liters' => $liters,
                    'price_per_liter' => $price,
                    'total_cost' => $liters * $price, // ✅ FIXED
                    'odometer' => rand(10000, 50000),
                ]);
            }
        }
    }
}