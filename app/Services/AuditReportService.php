<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Services\MaintenanceService;

class AuditReportService
{
    protected MaintenanceService $maintenanceService;

    public function __construct(MaintenanceService $maintenanceService)
    {
        $this->maintenanceService = $maintenanceService;
    }

    /**
     * Generate full audit report for a vehicle
     */
    public function generateVehicleReport($vehicleId)
    {
        $vehicle = Vehicle::with([
            'fuelLogs',
            'trips',
            'driver',
            'documents',
            'maintenanceRecords' // ✅ IMPORTANT ADD
        ])->findOrFail($vehicleId);

        // -----------------------------
        // FUEL ANALYSIS
        // -----------------------------
        $totalFuel = $vehicle->fuelLogs->sum('liters');
        $totalFuelCost = $vehicle->fuelLogs->sum('total_cost');
        $avgFuelPrice = $vehicle->fuelLogs->avg('price_per_liter');

        // -----------------------------
        // TRIP ANALYSIS
        // -----------------------------
        $totalDistance = $vehicle->trips->sum('distance');

        $lastTrip = $vehicle->trips
            ->sortByDesc('date')
            ->first();

        $lastOdometer = $lastTrip?->end_odometer ?? 0;

        // -----------------------------
        // PERFORMANCE METRICS
        // -----------------------------
        $fuelEfficiency = $totalFuel > 0
            ? $totalDistance / $totalFuel
            : 0;

        $costPerKm = $totalDistance > 0
            ? $totalFuelCost / $totalDistance
            : 0;

        // -----------------------------
        // DRIVER INFO
        // -----------------------------
        $driver = $vehicle->driver;

        $licenseStatus = null;

        if ($driver && $driver->license_expiry_date) {
            $daysLeft = now()->diffInDays($driver->license_expiry_date, false);

            if ($daysLeft < 0) {
                $licenseStatus = 'EXPIRED';
            } elseif ($daysLeft <= 30) {
                $licenseStatus = 'EXPIRING SOON';
            } else {
                $licenseStatus = 'VALID';
            }
        }

        // -----------------------------
        // DOCUMENTS
        // -----------------------------
        $documents = [];

        foreach ($vehicle->documents as $doc) {

            $daysLeft = $doc->expiry_date
                ? now()->diffInDays($doc->expiry_date, false)
                : null;

            if (is_null($daysLeft)) {
                $status = 'UNKNOWN';
            } elseif ($daysLeft < 0) {
                $status = 'EXPIRED';
            } elseif ($daysLeft <= 30) {
                $status = 'EXPIRING SOON';
            } else {
                $status = 'VALID';
            }

            $documents[] = [
                'type' => $doc->type,
                'number' => $doc->document_number,
                'issue_date' => $doc->issue_date,
                'expiry_date' => $doc->expiry_date,
                'status' => $status,
            ];
        }

        // -----------------------------
        // 🔧 MAINTENANCE ANALYSIS (NEW)
        // -----------------------------
        $maintenance = $this->maintenanceService->getMaintenanceSummary($vehicleId);

        // -----------------------------
        // FINAL RESPONSE
        // -----------------------------
        return [

            // MAIN
            'vehicle' => $vehicle,

            // FUEL
            'total_fuel' => round($totalFuel, 2),
            'total_fuel_cost' => round($totalFuelCost, 2),
            'avg_fuel_price' => round($avgFuelPrice, 2),

            // TRIP
            'total_distance' => round($totalDistance, 2),
            'last_odometer' => $lastOdometer,

            // PERFORMANCE
            'fuel_efficiency' => round($fuelEfficiency, 2),
            'cost_per_km' => round($costPerKm, 2),

            // DRIVER
            'driver' => $driver,
            'license_status' => $licenseStatus,

            // DOCUMENTS
            'documents' => $documents,

            // 🔧 MAINTENANCE (NEW INTEGRATION)
            'maintenance' => $maintenance,
        ];
    }
}