<?php

namespace App\Filament\Resources\DeathReports;

use App\Filament\Resources\DeathReports\Pages\CreateDeathReport;
use App\Filament\Resources\DeathReports\Pages\EditDeathReport;
use App\Filament\Resources\DeathReports\Pages\ListDeathReports;
use App\Filament\Resources\DeathReports\Schemas\DeathReportForm;
use App\Filament\Resources\DeathReports\Tables\DeathReportsTable;
use App\Models\DeathReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DeathReportResource extends Resource
{
    protected static ?string $model = DeathReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Kematian & Santunan';
    protected static ?string $navigationLabel = 'Laporan Kematian';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return DeathReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeathReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDeathReports::route('/'),
            'create' => CreateDeathReport::route('/create'),
            'edit' => EditDeathReport::route('/{record}/edit'),
        ];
    }
}
