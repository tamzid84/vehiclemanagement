<?php

namespace App\Filament\Resources\MaintenanceRecords;

use App\Filament\Resources\MaintenanceRecords\Pages\ManageMaintenanceRecords;
use App\Models\MaintenanceRecord;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaintenanceRecordResource extends Resource
{
    protected static ?string $model = MaintenanceRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrench;

    protected static ?string $navigationLabel = 'Maintenance Records';

    protected static ?string $pluralLabel = 'Maintenance Records';

    protected static ?string $recordTitleAttribute = 'maintenance_type';

    // -------------------------
    // FORM
    // -------------------------
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            
            // Vehicle Relation
            Select::make('vehicle_id')
                ->relationship('vehicle', 'name')
                ->searchable()
                ->required(),

            // Maintenance Type
            Select::make('maintenance_type')
                ->options([
                    'preventive' => 'Preventive',
                    'repair' => 'Repair',
                    'emergency' => 'Emergency',
                    'inspection' => 'Inspection',
                ])
                ->required(),

            DatePicker::make('service_date')
                ->required(),

            DatePicker::make('next_service_date'),

            TextInput::make('odometer')
                ->numeric()
                ->label('Odometer (KM)'),

            TextInput::make('cost')
                ->numeric()
                ->prefix('৳')
                ->required(),

            TextInput::make('vendor_name'),

            TextInput::make('workshop_name'),

            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ])
                ->default('completed')
                ->required(),

            TextInput::make('invoice_no'),

            Textarea::make('description')
                ->columnSpanFull(),

            FileUpload::make('attachments')
                ->multiple()
                ->directory('maintenance-docs')
                ->downloadable(),
        ]);
    }

    // -------------------------
    // TABLE
    // -------------------------
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('vehicle.name')
                    ->label('Vehicle')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('maintenance_type')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'repair' => 'danger',
                        'preventive' => 'primary',
                        'emergency' => 'warning',
                        'inspection' => 'success',
                    }),

                TextColumn::make('service_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('cost')
                    ->money('BDT')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pending' => 'warning',
                        'in_progress' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    }),

                TextColumn::make('next_service_date')
                    ->date()
                    ->label('Next Service'),
            ])
            ->filters([
                //
            ])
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

    // -------------------------
    // PAGES
    // -------------------------
    public static function getPages(): array
    {
        return [
            'index' => ManageMaintenanceRecords::route('/'),
        ];
    }
}