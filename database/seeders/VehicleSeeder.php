<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        Vehicle::insert([
            [
                'name' => 'Toyota Hilux-01',
                'registration_number' => 'DHAKA-TA-1001',
                'type' => 'Pickup',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Toyota Hiace-02',
                'registration_number' => 'DHAKA-METRO-2002',
                'type' => 'Microbus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Isuzu Truck-03',
                'registration_number' => 'CTG-TR-3003',
                'type' => 'Truck',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}