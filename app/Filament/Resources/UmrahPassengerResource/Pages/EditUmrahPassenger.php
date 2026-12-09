<?php

namespace App\Filament\Resources\UmrahPassengerResource\Pages;

use App\Filament\Resources\UmrahPassengerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUmrahPassenger extends EditRecord
{
    protected static string $resource = UmrahPassengerResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
