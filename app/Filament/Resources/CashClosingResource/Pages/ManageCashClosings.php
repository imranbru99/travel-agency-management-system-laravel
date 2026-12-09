<?php

namespace App\Filament\Resources\CashClosingResource\Pages;

use App\Filament\Resources\CashClosingResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Model;

class ManageCashClosings extends ManageRecords
{
    protected static string $resource = CashClosingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->using(fn (array $data): Model => CashClosingResource::createClosing($data)),
        ];
    }
}
