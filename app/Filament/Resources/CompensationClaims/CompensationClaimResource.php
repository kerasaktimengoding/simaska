<?php

namespace App\Filament\Resources\CompensationClaims;

use App\Filament\Resources\CompensationClaims\Pages\CreateCompensationClaim;
use App\Filament\Resources\CompensationClaims\Pages\EditCompensationClaim;
use App\Filament\Resources\CompensationClaims\Pages\ListCompensationClaims;
use App\Filament\Resources\CompensationClaims\Schemas\CompensationClaimForm;
use App\Filament\Resources\CompensationClaims\Tables\CompensationClaimsTable;
use App\Models\CompensationClaim;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompensationClaimResource extends Resource
{
    protected static ?string $model = CompensationClaim::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Kematian & Santunan';
    protected static ?string $navigationLabel = 'Klaim Santunan';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CompensationClaimForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompensationClaimsTable::configure($table);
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
            'index' => ListCompensationClaims::route('/'),
            'create' => CreateCompensationClaim::route('/create'),
            'edit' => EditCompensationClaim::route('/{record}/edit'),
        ];
    }
}
