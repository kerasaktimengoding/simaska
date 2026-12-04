<?php

namespace App\Filament\Resources\CompensationDisbursements\Pages;

use App\Filament\Resources\CompensationDisbursements\CompensationDisbursementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompensationDisbursements extends ListRecords
{
    protected static string $resource = CompensationDisbursementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
