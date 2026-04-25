<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\FleetOverview;
use App\Filament\Widgets\ExpiryChart;
use App\Filament\Widgets\FuelStats;
use App\Filament\Widgets\TripStats;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        return [
            FleetOverview::class,
            ExpiryChart::class,
            FuelStats::class,
            TripStats::class,
        ];
    }

    public function getColumns(): int | array
    {
        return 2;
    }
}