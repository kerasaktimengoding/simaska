<?php

namespace App\Filament\Resources\CompensationDisbursements;

use App\Filament\Resources\CompensationDisbursements\Pages\CreateCompensationDisbursement;
use App\Filament\Resources\CompensationDisbursements\Pages\EditCompensationDisbursement;
use App\Filament\Resources\CompensationDisbursements\Pages\ListCompensationDisbursements;
use App\Filament\Resources\CompensationDisbursements\Schemas\CompensationDisbursementForm;
use App\Filament\Resources\CompensationDisbursements\Tables\CompensationDisbursementsTable;
use App\Models\CompensationDisbursement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompensationDisbursementResource extends Resource
{
    protected static ?string $model = CompensationDisbursement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Kematian & Santunan';
    protected static ?string $navigationLabel = 'Penyaluran Santunan';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return CompensationDisbursementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompensationDisbursementsTable::configure($table);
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
            'index' => ListCompensationDisbursements::route('/'),
            'create' => CreateCompensationDisbursement::route('/create'),
            'edit' => EditCompensationDisbursement::route('/{record}/edit'),
        ];
    }
}
