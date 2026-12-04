<?php

namespace App\Filament\Resources\Memberships\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembershipsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('membership_number')->label('No. Anggota')->searchable()->sortable(),
                TextColumn::make('household.head_of_family')->label('Kepala Keluarga')->searchable(),
                TextColumn::make('joined_at')->label('Tgl Bergabung')->date('d M Y')->sortable(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
