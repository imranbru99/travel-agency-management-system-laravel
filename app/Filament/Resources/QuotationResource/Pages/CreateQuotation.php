<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Services\QuotationService;
use Filament\Resources\Pages\CreateRecord;

class CreateQuotation extends CreateRecord
{
    protected static string $resource = QuotationResource::class;

    protected function afterCreate(): void
    {
        /** @var Quotation $record */
        $record = $this->record;
        app(QuotationService::class)->recalculate($record);
    }
}
