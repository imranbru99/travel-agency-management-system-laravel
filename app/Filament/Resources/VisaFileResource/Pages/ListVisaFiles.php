<?php

namespace App\Filament\Resources\VisaFileResource\Pages;

use App\Filament\Resources\VisaFileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVisaFiles extends ListRecords
{
    protected static string $resource = VisaFileResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
