<?php

namespace App\Services;

use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

class FuelService
{
    /**
     * Calculate fuel efficiency (KM per liter)
     */
    public function calculateEfficiency(float $distance, float $fuelUsed): float
    {
        if ($fuelUsed <= 0) {
            return 0;
        }

        return round($distance / $fuelUsed, 2);
    }

    /**
     * Calculate total fuel cost
     */
    public function calculateCost(float $liters, float $pricePerLiter): float
    {
        return round($liters * $pricePerLiter, 2);
    }

    /**
     * Get vehicle average fuel efficiency
     */
    public function vehicleAverageEfficiency(int $vehicleId): float
    {
        $logs = FuelLog::where('vehicle_id', $vehicleId)->get();

        if ($logs->isEmpty()) {
            return 0;
        }

        $totalLiters = $logs->sum('liters');
        $totalDistance = $this->getVehicleTotalDistance($vehicleId);

        return $this->calculateEfficiency($totalDistance, $totalLiters);
    }

    /**
     * Get total distance from trips
     */
    public function getVehicleTotalDistance(int $vehicleId): float
    {
        return \App\Models\Trip::where('vehicle_id', $vehicleId)
            ->sum('distance');
    }

    /**
     * Detect abnormal fuel usage (possible fuel theft)
     */
    public function detectAnomaly(FuelLog $log): array
    {
        $vehicle = Vehicle::find($log->vehicle_id);

        $expectedAvg = $vehicle->expected_avg ?? 10;

        $tripDistance = $this->getVehicleTotalDistance($log->vehicle_id);
        $efficiency = $this->calculateEfficiency($tripDistance, $log->liters);

        $status = 'normal';
        $riskScore = 0;

        // Rule 1: Low efficiency
        if ($efficiency < ($expectedAvg * 0.7)) {
            $status = 'warning';
            $riskScore += 40;
        }

        // Rule 2: Very high fuel consumption
        if ($log->liters > 100) {
            $status = 'suspicious';
            $riskScore += 30;
        }

        // Rule 3: No trip but fuel added
        if ($tripDistance == 0 && $log->liters > 0) {
            $status = 'high_risk';
            $riskScore += 50;
        }

        return [
            'status' => $status,
            'risk_score' => min($riskScore, 100),
            'efficiency' => $efficiency,
            'expected' => $expectedAvg,
        ];
    }

    /**
     * Monthly fuel consumption summary
     */
    public function monthlySummary(int $vehicleId): array
    {
        $logs = FuelLog::where('vehicle_id', $vehicleId)
            ->whereMonth('date', now()->month)
            ->get();

        return [
            'total_liters' => $logs->sum('liters'),
            'total_cost' => $logs->sum('total_cost'),
            'avg_cost_per_liter' => $logs->avg('price_per_liter'),
        ];
    }

    /**
     * Get top fuel consuming vehicles
     */
    public function topConsumers(int $limit = 5): Collection
    {
        return FuelLog::selectRaw('vehicle_id, SUM(liters) as total_liters')
            ->groupBy('vehicle_id')
            ->orderByDesc('total_liters')
            ->limit($limit)
            ->with('vehicle')
            ->get();
    }

    /**
     * Smart insight generator
     */
    public function generateInsight(int $vehicleId): string
    {
        $efficiency = $this->vehicleAverageEfficiency($vehicleId);

        if ($efficiency < 5) {
            return "Critical: Very low fuel efficiency detected.";
        }

        if ($efficiency < 8) {
            return "Warning: Fuel efficiency below normal range.";
        }

        return "Good: Vehicle operating efficiently.";
    }
}