<?php

namespace App\Filament\Resources\FinancialTransactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FinancialTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cash_account_id')
                    ->label('Akun Kas')
                    ->relationship('cashAccount', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('transaction_date')
                    ->label('Tanggal Transaksi')
                    ->default(now())
                    ->required(),
                Select::make('type')
                    ->label('Jenis Transaksi')
                    ->options([
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                    ])
                    ->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Iuran Warga' => 'Iuran Warga',
                        'Santunan' => 'Santunan',
                        'Operasional' => 'Operasional',
                        'Donasi' => 'Donasi',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->searchable(),
                TextInput::make('amount')
                    ->label('Nominal')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                TextInput::make('reference_number')
                    ->label('Nomor Referensi')
                    ->maxLength(100),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
