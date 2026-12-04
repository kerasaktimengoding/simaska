<?php

namespace App\Filament\Resources\CompensationDisbursements\Pages;

use App\Filament\Resources\CompensationDisbursements\CompensationDisbursementResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompensationDisbursement extends EditRecord
{
    protected static string $resource = CompensationDisbursementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
