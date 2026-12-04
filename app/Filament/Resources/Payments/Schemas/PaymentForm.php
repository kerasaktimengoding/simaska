<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Household;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('union_code')
                    ->label('Kode Nomor Serikat Kematian')
                    ->numeric()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        if (! $state) {
                            return;
                        }
                        $householdId = Household::where('union_code', $state)->value('id');
                        if ($householdId) {
                            $set('household_id', $householdId);
                        }
                    })
                    ->maxLength(30),
                Select::make('household_id')
                    ->label('Kartu Keluarga')
                    ->relationship('household', 'head_of_family')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        if (! $state) {
                            return;
                        }
                        $unionCode = Household::whereKey($state)->value('union_code');
                        if ($unionCode) {
                            $set('union_code', $unionCode);
                        }
                    })
                    ->required(),
                Select::make('contribution_invoice_id')
                    ->label('Tagihan Iuran (Opsional)')
                    ->relationship('contributionInvoice', 'invoice_number')
                    ->searchable()
                    ->preload(),
                Select::make('death_report_id')
                    ->label('Untuk Santunan (Almarhum/ah)')
                    ->relationship('deathReport', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => ($record->member?->name ?? 'Warga') . ' (' . optional($record->death_date)->format('d M Y') . ')')
                    ->searchable()
                    ->preload(),
                TextInput::make('payment_number')->label('Nomor Pembayaran')->required()->unique(ignoreRecord: true),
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
