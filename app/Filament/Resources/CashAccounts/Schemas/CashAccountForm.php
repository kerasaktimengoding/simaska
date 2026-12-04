<?php

namespace App\Filament\Resources\CashAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CashAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Akun Kas')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->label('Tipe Akun')
                    ->options([
                        'tunai' => 'Kas Tunai',
                        'bank' => 'Rekening Bank',
                    ])
                    ->default('tunai')
                    ->required(),
                TextInput::make('account_number')
                    ->label('Nomor Rekening')
                    ->maxLength(100),
                TextInput::make('balance')
                    ->label('Saldo Awal / Saat Ini')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->required(),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
