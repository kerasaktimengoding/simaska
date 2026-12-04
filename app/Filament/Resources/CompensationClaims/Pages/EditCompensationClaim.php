<?php

namespace App\Filament\Resources\CompensationClaims\Pages;

use App\Filament\Resources\CompensationClaims\CompensationClaimResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompensationClaim extends EditRecord
{
    protected static string $resource = CompensationClaimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
