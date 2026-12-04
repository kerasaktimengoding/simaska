<?php

namespace App\Filament\Resources\ContributionTypes;

use App\Filament\Resources\ContributionTypes\Pages\CreateContributionType;
use App\Filament\Resources\ContributionTypes\Pages\EditContributionType;
use App\Filament\Resources\ContributionTypes\Pages\ListContributionTypes;
use App\Filament\Resources\ContributionTypes\Schemas\ContributionTypeForm;
use App\Filament\Resources\ContributionTypes\Tables\ContributionTypesTable;
use App\Models\ContributionType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContributionTypeResource extends Resource
{
    protected static ?string $model = ContributionType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Iuran & Pembayaran';
    protected static ?string $navigationLabel = 'Jenis Iuran';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ContributionTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContributionTypesTable::configure($table);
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
            'index' => ListContributionTypes::route('/'),
            'create' => CreateContributionType::route('/create'),
            'edit' => EditContributionType::route('/{record}/edit'),
        ];
    }
}
