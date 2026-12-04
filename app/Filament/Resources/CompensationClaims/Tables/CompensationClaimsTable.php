<?php

namespace App\Filament\Resources\CompensationClaims\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompensationClaimsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('claim_number')->label('No. Klaim')->searchable()->sortable(),
                TextColumn::make('deathReport.member.name')->label('Nama Warga')->searchable(),
                TextColumn::make('claim_date')->label('Tgl Klaim')->date('d M Y')->sortable(),
                TextColumn::make('amount')->label('Nominal')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
