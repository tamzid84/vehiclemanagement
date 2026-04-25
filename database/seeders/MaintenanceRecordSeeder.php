<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MaintenanceRecord;

class MaintenanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        MaintenanceRecord::create([
        'vehicle_id' => 1,
        'maintenance_type' => 'repair',
        'service_date' => now(),
        'cost' => 1500,
        'status' => 'completed',
    ]);
    }
}
