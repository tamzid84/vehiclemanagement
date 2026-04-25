<?php

namespace App\Filament\Resources\Trips;

use App\Filament\Resources\Trips\Pages\ManageTrips;
use App\Models\Trip;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $recordTitleAttribute = 'id';

    // ---------------- FORM ----------------
    public static function form(Schema $schema): Schema
    {
        return $schema->components([

            // Vehicle selection (IMPORTANT FIX)
            Select::make('vehicle_id')
                ->relationship('vehicle', 'name')
                ->searchable()
                ->required(),

            DatePicker::make('date')
                ->required(),

            TextInput::make('start_odometer')
                ->numeric()
                ->required(),

            TextInput::make('end_odometer')
                ->numeric()
                ->required(),

            // Auto calculated field (optional display)
            TextInput::make('distance')
                ->numeric()
                ->disabled()
                ->dehydrated(false),
        ]);
    }

    // ---------------- TABLE ----------------
    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([

                TextColumn::make('vehicle.name')
                    ->label('Vehicle')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                TextColumn::make('start_odometer')
                    ->label('Start KM'),

                TextColumn::make('end_odometer')
                    ->label('End KM'),

                TextColumn::make('distance')
                    ->label('Distance (KM)')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    // ---------------- PAGES ----------------
    public static function getPages(): array
    {
        return [
            'index' => ManageTrips::route('/'),
        ];
    }
}