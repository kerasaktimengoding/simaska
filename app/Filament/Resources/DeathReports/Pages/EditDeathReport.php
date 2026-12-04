<?php

namespace App\Filament\Resources\DeathReports\Pages;

use App\Filament\Resources\DeathReports\DeathReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDeathReport extends EditRecord
{
    protected static string $resource = DeathReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
