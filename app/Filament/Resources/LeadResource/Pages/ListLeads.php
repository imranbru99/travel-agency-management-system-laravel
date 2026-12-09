<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Filament\Pages\LeadKanbanBoard;
use App\Filament\Resources\LeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('kanban')
                ->label('Kanban Board')
                ->icon('heroicon-o-view-columns')
                ->url(fn (): string => LeadKanbanBoard::getUrl()),
            Actions\CreateAction::make(),
        ];
    }
}
