<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\MaintenanceRecord;

class MaintenanceService
{
    /**
     * Get maintenance summary for a vehicle
     */
    public function getMaintenanceSummary($vehicleId)
    {
        $vehicle = Vehicle::with('maintenanceRecords')->findOrFail($vehicleId);

        $records = $vehicle->maintenanceRecords;

        $totalCost = $records->sum('cost');

        $completed = $records->where('status', 'completed')->count();
        $pending = $records->where('status', 'pending')->count();
        $inProgress = $records->where('status', 'in_progress')->count();

        $lastService = $records->sortByDesc('service_date')->first();

        $nextService = $records
            ->whereNotNull('next_service_date')
            ->sortBy('next_service_date')
            ->first();

        return [
            'total_maintenance_cost' => round($totalCost, 2),

            'completed_jobs' => $completed,
            'pending_jobs' => $pending,
            'in_progress_jobs' => $inProgress,

            'last_service_date' => $lastService?->service_date,
            'next_service_date' => $nextService?->next_service_date,

            'total_records' => $records->count(),
        ];
    }

    /**
     * Get maintenance alerts (due soon vehicles)
     */
    public function getDueMaintenanceAlerts()
    {
        return MaintenanceRecord::with('vehicle')
            ->whereDate('next_service_date', '<=', now()->addDays(7))
            ->where('status', 'completed')
            ->get();
    }

    /**
     * Monthly maintenance cost
     */
    public function getMonthlyCost($month = null)
    {
        $month = $month ?? now()->month;

        return MaintenanceRecord::whereMonth('service_date', $month)
            ->sum('cost');
    }

    /**
     * Vehicle downtime (simple logic)
     */
    public function getDowntime($vehicleId)
    {
        return MaintenanceRecord::where('vehicle_id', $vehicleId)
            ->where('status', 'completed')
            ->count();
    }
}