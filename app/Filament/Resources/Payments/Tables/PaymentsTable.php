<?php

namespace App\Filament\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('payment_number')->label('No. Pembayaran')->searchable()->sortable(),
                TextColumn::make('union_code')->label('Kode Serikat Kematian')->searchable()->placeholder('-'),
                TextColumn::make('household.head_of_family')->label('Kepala Keluarga')->searchable(),
                TextColumn::make('deathReport.member.name')->label('Untuk Almarhum/ah')->placeholder('Iuran Umum'),
                TextColumn::make('payment_date')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('amount')->label('Nominal')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('method')->label('Metode')->badge(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
