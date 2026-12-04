<?php

namespace App\Filament\Resources\CompensationDisbursements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompensationDisbursementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('compensation_claim_id')
                    ->label('Klaim Santunan')
                    ->relationship('compensationClaim', 'claim_number')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('disbursement_date')->label('Tanggal Penyaluran')->default(now())->required(),
                TextInput::make('amount')->label('Nominal')->numeric()->prefix('Rp')->required(),
                TextInput::make('recipient_name')->label('Nama Penerima')->required(),
                Select::make('method')
                    ->label('Metode')
                    ->options(['tunai' => 'Tunai', 'transfer' => 'Transfer Bank'])
                    ->default('tunai')
                    ->required(),
                Textarea::make('notes')->label('Catatan')->rows(3)->columnSpanFull(),
            ]);
    }
}
