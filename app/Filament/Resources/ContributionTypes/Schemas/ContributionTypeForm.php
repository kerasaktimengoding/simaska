<?php

namespace App\Filament\Resources\ContributionTypes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContributionTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama Jenis Iuran')->required()->maxLength(255),
                TextInput::make('amount')->label('Nominal')->numeric()->prefix('Rp')->required(),
                Select::make('period')
                    ->label('Periode')
                    ->options(['bulanan' => 'Bulanan', 'tahunan' => 'Tahunan', 'insidental' => 'Insidental'])
                    ->default('bulanan')
                    ->required(),
                Textarea::make('description')->label('Keterangan')->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ]);
    }
}
