<?php

namespace App\Filament\Resources\VillageSettings;

use App\Filament\Resources\VillageSettings\Pages\CreateVillageSetting;
use App\Filament\Resources\VillageSettings\Pages\EditVillageSetting;
use App\Filament\Resources\VillageSettings\Pages\ListVillageSettings;
use App\Filament\Resources\VillageSettings\Schemas\VillageSettingForm;
use App\Filament\Resources\VillageSettings\Tables\VillageSettingsTable;
use App\Models\VillageSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VillageSettingResource extends Resource
{
    protected static ?string $model = VillageSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Desa';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return VillageSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageSettingsTable::configure($table);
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
            'index' => ListVillageSettings::route('/'),
            'create' => CreateVillageSetting::route('/create'),
            'edit' => EditVillageSetting::route('/{record}/edit'),
        ];
    }
}
