<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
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
                Select::make('contribution_invoice_id')
                    ->label('Tagihan Iuran (Opsional)')
                    ->relationship('contributionInvoice', 'invoice_number')
                    ->searchable()
                    ->preload(),
                TextInput::make('payment_number')->label('Nomor Pembayaran')->required()->unique(ignoreRecord: true),
                TextInput::make('union_code')
                    ->label('Kode Nomor Serikat Kematian')
                    ->numeric()
                    ->maxLength(30),
                DatePicker::make('payment_date')->label('Tanggal Bayar')->default(now())->required(),
                TextInput::make('amount')->label('Nominal')->numeric()->prefix('Rp')->required(),
                Select::make('method')
                    ->label('Metode')
                    ->options(['tunai' => 'Tunai', 'transfer' => 'Transfer Bank', 'qris' => 'QRIS'])
                    ->default('tunai')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'])
                    ->default('verified')
                    ->required(),
                Textarea::make('notes')->label('Catatan')->rows(3)->columnSpanFull(),
            ]);
    }
}
