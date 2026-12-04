<?php

namespace App\Filament\Resources\ContributionInvoices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContributionInvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')->label('No. Tagihan')->searchable()->sortable(),
                TextColumn::make('household.head_of_family')->label('Kepala Keluarga')->searchable(),
                TextColumn::make('contributionType.name')->label('Jenis Iuran'),
                TextColumn::make('period_label')->label('Periode'),
                TextColumn::make('amount')->label('Nominal')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
