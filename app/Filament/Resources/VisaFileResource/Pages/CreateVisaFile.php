<?php

namespace App\Filament\Resources\VisaFileResource\Pages;

use App\Filament\Resources\VisaFileResource;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Services\VisaService;
use Filament\Resources\Pages\CreateRecord;

class CreateVisaFile extends CreateRecord
{
    protected static string $resource = VisaFileResource::class;

    protected function afterCreate(): void
    {
        /** @var VisaFile $record */
        $record = $this->record;
        app(VisaService::class)->initializeFile($record);
    }
}
