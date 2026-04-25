<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trip;
use App\Models\Vehicle;
use Carbon\Carbon;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {

            for ($i = 0; $i < 10; $i++) {

                $start = rand(10000, 50000);
                $end = $start + rand(50, 500);

                Trip::create([
                    'vehicle_id' => $vehicle->id,
                    'start_odometer' => $start,
                    'end_odometer' => $end,
                    'distance' => $end - $start,

                    // ✅ Better: keep as Carbon object
                    'date' => Carbon::now()->subDays(rand(1, 60)),
                ]);
            }
        }
    }
}