<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Vehicle;
use App\Models\VehicleDocument;
use App\Models\Driver;

class FleetOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalVehicles = Vehicle::count();

        $expiredDocs = VehicleDocument::where('expiry_date', '<', now())->count();

        $expiringDocs = VehicleDocument::whereBetween('expiry_date', [
            now(),
            now()->addDays(30)
        ])->count();

        $expiredLicenses = Driver::where('license_expiry_date', '<', now())->count();

        return [
            Stat::make('Total Vehicles', $totalVehicles)
                ->color('primary'),

            Stat::make('Expired Documents', $expiredDocs)
                ->color('danger'),

            Stat::make('Expiring Soon', $expiringDocs)
                ->color('warning'),

            Stat::make('Expired Licenses', $expiredLicenses)
                ->color('danger'),
        ];
    }
}