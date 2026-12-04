<?php

namespace App\Filament\Resources\Households\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HouseholdsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kk_number')->label('No. KK')->searchable()->sortable(),
                TextColumn::make('union_code')->label('Kode Serikat')->searchable()->placeholder('-'),
                TextColumn::make('head_of_family')->label('Kepala Keluarga')->searchable()->sortable(),
                TextColumn::make('rt')->label('RT')->placeholder('-'),
                TextColumn::make('rw')->label('RW')->placeholder('-'),
                TextColumn::make('phone')->label('Telepon')->placeholder('-'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
