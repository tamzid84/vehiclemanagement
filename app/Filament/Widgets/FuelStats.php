<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\FuelLog;

class FuelStats extends ChartWidget
{
    protected ?string $heading = 'Fuel Consumption by Vehicle';

    protected function getData(): array
    {
        $data = FuelLog::selectRaw('vehicle_id, SUM(liters) as total_liters')
            ->groupBy('vehicle_id')
            ->with('vehicle')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Fuel Consumption (Liters)',

                    // 🎨 Deep enterprise-grade colors
                    'backgroundColor' => [
                        '#0D47A1', // deep blue
                        '#1B5E20', // deep green
                        '#4A148C', // deep purple
                        '#B71C1C', // deep red
                        '#E65100', // deep orange
                        '#263238', // dark slate
                        '#006064', // teal deep
                        '#33691E', // olive green
                        '#880E4F', // dark pink
                        '#3E2723', // brown dark
                    ],

                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,

                    'data' => $data->pluck('total_liters')->toArray(),
                ],
            ],

            'labels' => $data->map(function ($item) {
                return $item->vehicle->name ?? 'Unknown';
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie'; // you can also change to 'doughnut'
    }
}