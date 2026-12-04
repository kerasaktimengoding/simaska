<?php

namespace App\Filament\Resources\VillageSettings\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VillageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')->label('Kunci Pengaturan')->required()->unique(ignoreRecord: true),
                TextInput::make('description')->label('Keterangan')->maxLength(255),
                Textarea::make('value')->label('Nilai')->rows(3)->columnSpanFull(),
            ]);
    }
}
