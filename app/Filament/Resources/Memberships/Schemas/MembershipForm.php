<?php

namespace App\Filament\Resources\Memberships\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MembershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('household_id')
                    ->label('Kartu Keluarga')
                    ->relationship('household', 'head_of_family')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('membership_number')
                    ->label('Nomor Anggota')
                    ->required()
                    ->unique(ignoreRecord: true),
                DatePicker::make('joined_at')
                    ->label('Tanggal Bergabung')
                    ->default(now()),
                Select::make('status')
                    ->label('Status Keanggotaan')
                    ->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])
                    ->default('aktif')
                    ->required(),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
