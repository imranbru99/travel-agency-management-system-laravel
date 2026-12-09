<?php

namespace App\Filament\Resources\TicketSaleResource\Pages;

use App\Filament\Resources\TicketSaleResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTicketSales extends ManageRecords
{
    protected static string $resource = TicketSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
