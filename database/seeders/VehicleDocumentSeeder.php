<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\VehicleDocument;

class VehicleDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {

            VehicleDocument::insert([

                // INSURANCE
                [
                    'vehicle_id' => $vehicle->id,
                    'type' => 'insurance',
                    'document_number' => 'INS-' . rand(1000, 9999),
                    'issue_date' => now()->subMonths(6),
                    'expiry_date' => now()->addMonths(6),
                ],

                // TAX
                [
                    'vehicle_id' => $vehicle->id,
                    'type' => 'tax',
                    'document_number' => 'TAX-' . rand(1000, 9999),
                    'issue_date' => now()->subMonths(12),
                    'expiry_date' => now()->subDays(5), // expired
                ],

                // FITNESS
                [
                    'vehicle_id' => $vehicle->id,
                    'type' => 'fitness',
                    'document_number' => 'FIT-' . rand(1000, 9999),
                    'issue_date' => now()->subMonths(11),
                    'expiry_date' => now()->addDays(25), // expiring soon
                ],

                // TOKEN
                [
                    'vehicle_id' => $vehicle->id,
                    'type' => 'token',
                    'document_number' => 'TOK-' . rand(1000, 9999),
                    'issue_date' => now()->subMonths(1),
                    'expiry_date' => now()->addMonths(11),
                ],

            ]);
        }
    }
}