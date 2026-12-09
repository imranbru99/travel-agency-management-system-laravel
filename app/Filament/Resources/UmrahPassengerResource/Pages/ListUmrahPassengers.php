<?php

namespace App\Filament\Resources\UmrahPassengerResource\Pages;

use App\Filament\Resources\UmrahPassengerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUmrahPassengers extends ListRecords
{
    protected static string $resource = UmrahPassengerResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
