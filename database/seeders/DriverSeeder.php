<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        Driver::insert([
            [
                'name' => 'Abdul Karim',
                'phone' => '01710000001',
                'license_number' => 'DL-1001',
                'license_expiry_date' => now()->addMonths(6),
            ],
            [
                'name' => 'Rahim Uddin',
                'phone' => '01710000002',
                'license_number' => 'DL-1002',
                'license_expiry_date' => now()->subDays(10), // expired
            ],
            [
                'name' => 'Jamal Hossain',
                'phone' => '01710000003',
                'license_number' => 'DL-1003',
                'license_expiry_date' => now()->addDays(20), // expiring soon
            ],
        ]);
    }
}