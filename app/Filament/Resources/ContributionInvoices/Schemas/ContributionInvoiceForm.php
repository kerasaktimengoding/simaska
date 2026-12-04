<?php

namespace App\Filament\Resources\ContributionInvoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContributionInvoiceForm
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
                Select::make('contribution_type_id')
                    ->label('Jenis Iuran')
                    ->relationship('contributionType', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('invoice_number')->label('Nomor Tagihan')->required()->unique(ignoreRecord: true),
                TextInput::make('period_label')->label('Periode')->placeholder('Contoh: Desember 2026'),
                TextInput::make('amount')->label('Nominal')->numeric()->prefix('Rp')->required(),
                DatePicker::make('due_date')->label('Jatuh Tempo'),
                Select::make('status')
                    ->label('Status')
                    ->options(['unpaid' => 'Belum Lunas', 'paid' => 'Lunas', 'overdue' => 'Jatuh Tempo'])
                    ->default('unpaid')
                    ->required(),
            ]);
    }
}
