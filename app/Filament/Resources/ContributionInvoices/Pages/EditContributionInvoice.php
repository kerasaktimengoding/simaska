<?php

namespace App\Filament\Resources\ContributionInvoices\Pages;

use App\Filament\Resources\ContributionInvoices\ContributionInvoiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditContributionInvoice extends EditRecord
{
    protected static string $resource = ContributionInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
