<?php

namespace App\Filament\Resources\CompensationClaims\Pages;

use App\Filament\Resources\CompensationClaims\CompensationClaimResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompensationClaims extends ListRecords
{
    protected static string $resource = CompensationClaimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
