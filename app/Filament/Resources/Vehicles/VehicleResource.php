<?php

namespace App\Filament\Resources\Vehicles;

use App\Filament\Resources\Vehicles\Pages\ManageVehicles;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Services\AuditReportService;


class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    // ✔ This must match DB column
    protected static ?string $recordTitleAttribute = 'name';

    // ---------------- FORM ----------------
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('registration_number')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('type')
                ->maxLength(255),
        ]);
    }

    // ---------------- TABLE ----------------
    public static function table(Table $table): Table
{
    return $table
        ->recordTitleAttribute('name')
        ->columns([
            TextColumn::make('name')
                ->searchable()
                ->sortable(),

            TextColumn::make('registration_number')
                ->searchable()
                ->sortable(),

            TextColumn::make('type')
                ->badge(),
        ])
        ->filters([])
        ->recordActions([
            
            // 📄 PDF BUTTON (FIXED)
           Action::make('pdf_report')
        ->label('PDF Report')
        ->icon('heroicon-o-document-text')
        ->color('danger')
        ->url(fn ($record) => route('vehicle.report.pdf', $record->id))
        ->openUrlInNewTab(),
              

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
            'index' => ManageVehicles::route('/'),
        ];
    }
}