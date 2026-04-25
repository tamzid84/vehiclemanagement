<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Trip;

class TripStats extends ChartWidget
{
    protected ?string $heading = 'Trips by Vehicle';

    protected function getData(): array
    {
        $data = Trip::selectRaw('vehicle_id, COUNT(*) as total_trips')
            ->groupBy('vehicle_id')
            ->with('vehicle')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Trips',

                    // 🎨 Deep enterprise colors
                    'backgroundColor' => [
                        '#0D47A1', // deep blue
                        '#1B5E20', // deep green
                        '#4A148C', // deep purple
                        '#B71C1C', // deep red
                        '#E65100', // deep orange
                        '#263238', // dark slate
                        '#006064', // teal
                        '#33691E', // olive green
                    ],

                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,

                    'data' => $data->pluck('total_trips')->toArray(),
                ],
            ],

            'labels' => $data->map(function ($item) {
                return $item->vehicle->name ?? 'Unknown';
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; // or 'pie' for modern UI
    }
}