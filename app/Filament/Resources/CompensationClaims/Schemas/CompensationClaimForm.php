<?php

namespace App\Filament\Resources\CompensationClaims\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompensationClaimForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('death_report_id')
                    ->label('Laporan Kematian')
                    ->relationship('deathReport', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => ($record->member?->name ?? 'Warga') . ' (' . $record->death_date?->format('d M Y') . ')')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('claim_number')->label('Nomor Klaim')->required()->unique(ignoreRecord: true),
                DatePicker::make('claim_date')->label('Tanggal Klaim')->default(now())->required(),
                TextInput::make('amount')->label('Nominal Santunan')->numeric()->prefix('Rp')->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])
                    ->default('pending')
                    ->required(),
                Textarea::make('notes')->label('Catatan')->rows(3)->columnSpanFull(),
            ]);
    }
}
