<?php

namespace App\Filament\Resources\DeathReports\Pages;

use App\Filament\Resources\DeathReports\DeathReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeathReports extends ListRecords
{
    protected static string $resource = DeathReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
