<?php

namespace App\Filament\Resources\UmrahGroupResource\Pages;

use App\Filament\Resources\UmrahGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUmrahGroups extends ListRecords
{
    protected static string $resource = UmrahGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
