<?php

namespace App\Filament\Resources\VisaFileResource\Pages;

use App\Filament\Resources\VisaFileResource;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Services\VisaService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVisaFile extends EditRecord
{
    protected static string $resource = VisaFileResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }

    protected function afterSave(): void
    {
        /** @var VisaFile $record */
        $record = $this->record;
        app(VisaService::class)->recalculateFinancials($record);
    }
}
