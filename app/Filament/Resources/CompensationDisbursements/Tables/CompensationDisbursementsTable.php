<?php

namespace App\Filament\Resources\CompensationDisbursements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompensationDisbursementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('compensationClaim.claim_number')->label('No. Klaim')->searchable()->sortable(),
                TextColumn::make('disbursement_date')->label('Tgl Penyaluran')->date('d M Y')->sortable(),
                TextColumn::make('recipient_name')->label('Penerima')->searchable(),
                TextColumn::make('amount')->label('Nominal')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('method')->label('Metode')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
