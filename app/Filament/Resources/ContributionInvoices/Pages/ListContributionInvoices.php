<?php

namespace App\Filament\Resources\ContributionInvoices\Pages;

use App\Filament\Resources\ContributionInvoices\ContributionInvoiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContributionInvoices extends ListRecords
{
    protected static string $resource = ContributionInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
