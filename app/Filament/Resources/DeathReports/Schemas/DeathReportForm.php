<?php

namespace App\Filament\Resources\DeathReports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeathReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->label('Nama Warga')
                    ->relationship('member', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('death_date')->label('Tanggal Meninggal')->required(),
                TextInput::make('place_of_death')->label('Tempat Meninggal'),
                TextInput::make('cause_of_death')->label('Penyebab'),
                TextInput::make('reporter_name')->label('Nama Pelapor'),
                Select::make('status')
                    ->label('Status')
                    ->options(['reported' => 'Dilaporkan', 'verified' => 'Terverifikasi'])
                    ->default('reported')
                    ->required(),
                Textarea::make('notes')->label('Catatan')->rows(3)->columnSpanFull(),
            ]);
    }
}
