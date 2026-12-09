<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Services\AccountingService;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function afterCreate(): void
    {
        /** @var Invoice $record */
        $record = $this->record;
        app(AccountingService::class)->recalculateInvoice($record);
    }
}
