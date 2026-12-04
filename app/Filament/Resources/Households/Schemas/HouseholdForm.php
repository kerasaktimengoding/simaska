<?php

namespace App\Filament\Resources\Households\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HouseholdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kk_number')
                    ->label('Nomor KK')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(32),
                TextInput::make('union_code')
                    ->label('Kode Nomor Serikat Kematian')
                    ->numeric()
                    ->maxLength(30),
                TextInput::make('head_of_family')
                    ->label('Kepala Keluarga')
                    ->required()
                    ->maxLength(255),
                TextInput::make('rt')
                    ->label('RT')
                    ->maxLength(10),
                TextInput::make('rw')
                    ->label('RW')
                    ->maxLength(10),
                TextInput::make('phone')
                    ->label('No. Telepon / WA')
                    ->tel()
                    ->maxLength(30),
                Textarea::make('address')
                    ->label('Alamat Lengkap')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
