<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ActivityLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')->label('Pengguna')->relationship('user', 'name')->searchable()->preload(),
                TextInput::make('action')->label('Aksi')->required()->maxLength(255),
                Textarea::make('description')->label('Keterangan')->rows(3)->columnSpanFull(),
            ]);
    }
}
