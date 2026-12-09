<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Services\QuotationService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditQuotation extends EditRecord
{
    protected static string $resource = QuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }

    protected function afterSave(): void
    {
        /** @var Quotation $record */
        $record = $this->record;
        app(QuotationService::class)->recalculate($record);
    }
}
