<?php

namespace App\Filament\Resources\UmrahPassengerResource\Pages;

use App\Filament\Resources\UmrahPassengerResource;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Services\UmrahService;
use Filament\Resources\Pages\CreateRecord;

class CreateUmrahPassenger extends CreateRecord
{
    protected static string $resource = UmrahPassengerResource::class;

    protected function afterCreate(): void
    {
        /** @var UmrahPassenger $record */
        $record = $this->record;
        app(UmrahService::class)->enrollPassenger($record);
    }
}
