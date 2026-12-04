<?php

namespace App\Filament\Resources\ContributionInvoices;

use App\Filament\Resources\ContributionInvoices\Pages\CreateContributionInvoice;
use App\Filament\Resources\ContributionInvoices\Pages\EditContributionInvoice;
use App\Filament\Resources\ContributionInvoices\Pages\ListContributionInvoices;
use App\Filament\Resources\ContributionInvoices\Schemas\ContributionInvoiceForm;
use App\Filament\Resources\ContributionInvoices\Tables\ContributionInvoicesTable;
use App\Models\ContributionInvoice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContributionInvoiceResource extends Resource
{
    protected static ?string $model = ContributionInvoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | \UnitEnum | null $navigationGroup = 'Iuran & Pembayaran';
    protected static ?string $navigationLabel = 'Tagihan Iuran';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ContributionInvoiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContributionInvoicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContributionInvoices::route('/'),
            'create' => CreateContributionInvoice::route('/create'),
            'edit' => EditContributionInvoice::route('/{record}/edit'),
        ];
    }
}
