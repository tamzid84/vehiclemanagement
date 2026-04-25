<?php

namespace App\Filament\Resources\FuelLogs;

use App\Filament\Resources\FuelLogs\Pages\ManageFuelLogs;
use App\Models\FuelLog;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FuelLogResource extends Resource
{
    protected static ?string $model = FuelLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $recordTitleAttribute = 'id';

    // ---------------- FORM ----------------
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            
            // Vehicle dropdown (IMPORTANT FIX)
            Select::make('vehicle_id')
                ->relationship('vehicle', 'name')
                ->searchable()
                ->required(),

            DatePicker::make('date')
                ->required(),

            TextInput::make('liters')
                ->numeric()
                ->required(),

            TextInput::make('price_per_liter')
                ->numeric()
                ->required(),

            TextInput::make('odometer')
                ->numeric()
                ->required(),

            // Optional but useful display field
            TextInput::make('total_cost')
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

                TextColumn::make('liters')
                    ->sortable(),

                TextColumn::make('price_per_liter')
                    ->sortable(),

                TextColumn::make('total_cost')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('odometer')
                    ->label('KM Reading'),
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
            'index' => ManageFuelLogs::route('/'),
        ];
    }
}