<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberForm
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
                TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(32),
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                Select::make('gender')
                    ->label('Jenis Kelamin')
                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                    ->default('L')
                    ->required(),
                DatePicker::make('birth_date')
                    ->label('Tanggal Lahir'),
                TextInput::make('relationship')
                    ->label('Hubungan Keluarga')
                    ->placeholder('Kepala Keluarga / Istri / Anak'),
                TextInput::make('phone')
                    ->label('No. Telepon')
                    ->tel(),
                Select::make('status')
                    ->label('Status')
                    ->options(['aktif' => 'Aktif', 'meninggal' => 'Meninggal', 'pindah' => 'Pindah'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
