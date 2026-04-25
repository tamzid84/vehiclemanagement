<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\Driver;

class VehicleDriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = Driver::all();

        Vehicle::all()->each(function ($vehicle, $index) use ($drivers) {
            $vehicle->update([
                'driver_id' => $drivers[$index % $drivers->count()]->id
            ]);
        });
    }
}