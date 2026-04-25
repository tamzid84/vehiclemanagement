<?php

namespace App\Filament\Widgets;

use App\Models\VehicleDocument;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ExpiryChart extends TableWidget
{
    protected static ?string $heading = 'Vehicle & Driver Expiry Overview';

    // ✅ Full width widget
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder =>
                VehicleDocument::query()
                    ->with(['vehicle.driver'])
            )

            ->columns([

                // 🚗 Vehicle Name
                Tables\Columns\TextColumn::make('vehicle.name')
                    ->label('Vehicle')
                    ->searchable(),

                // 📄 Document Type
                Tables\Columns\TextColumn::make('type')
                    ->label('Document'),

                // 📅 Vehicle Expiry Date
                Tables\Columns\TextColumn::make('expiry_date')
                    ->label('Vehicle Expiry')
                    ->date(),

                // 🪪 Driver Name
                Tables\Columns\TextColumn::make('vehicle.driver.name')
                    ->label('Driver')
                    ->getStateUsing(fn ($record) => $record->vehicle->driver->name ?? '-'),

                // 🪪 License Expiry
                Tables\Columns\TextColumn::make('vehicle.driver.license_expiry_date')
                    ->label('License Expiry')
                    ->date(),

                // 🚗 Vehicle Status (FIXED LOGIC)
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Vehicle Status')
                    ->getStateUsing(function ($record) {

                        if (! $record->expiry_date) {
                            return 'unknown';
                        }

                        $expiry = Carbon::parse($record->expiry_date);

                        $daysLeft = now()->diffInDays($expiry, false);

                        if ($daysLeft < 0) {
                            return 'expired';
                        }

                        if ($daysLeft <= 30) {
                            return 'expiring';
                        }

                        return 'valid';
                    })
                    ->colors([
                        'danger' => 'expired',
                        'warning' => 'expiring',
                        'success' => 'valid',
                        'gray' => 'unknown',
                    ]),

                // 🪪 License Status (FIXED LOGIC)
                Tables\Columns\BadgeColumn::make('license_status')
                    ->label('License Status')
                    ->getStateUsing(function ($record) {

                        $driver = $record->vehicle->driver ?? null;

                        if (! $driver || ! $driver->license_expiry_date) {
                            return 'unknown';
                        }

                        $expiry = Carbon::parse($driver->license_expiry_date);

                        $daysLeft = now()->diffInDays($expiry, false);

                        if ($daysLeft < 0) {
                            return 'expired';
                        }

                        if ($daysLeft <= 30) {
                            return 'expiring';
                        }

                        return 'valid';
                    })
                    ->colors([
                        'danger' => 'expired',
                        'warning' => 'expiring',
                        'success' => 'valid',
                        'gray' => 'unknown',
                    ]),
            ]);
    }
}