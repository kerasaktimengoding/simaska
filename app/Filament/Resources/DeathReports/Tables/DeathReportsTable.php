<?php

namespace App\Filament\Resources\DeathReports\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DeathReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')->label('Nama Warga')->searchable()->sortable(),
                TextColumn::make('death_date')->label('Tgl Meninggal')->date('d M Y')->sortable(),
                TextColumn::make('place_of_death')->label('Tempat')->placeholder('-'),
                TextColumn::make('reporter_name')->label('Pelapor')->placeholder('-'),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
