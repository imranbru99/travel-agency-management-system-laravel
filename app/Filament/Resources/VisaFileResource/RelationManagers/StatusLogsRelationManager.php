<?php

namespace App\Filament\Resources\VisaFileResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class StatusLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'statusLogs';

    protected static ?string $title = 'Status History & Timeline';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('logged_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('from_status')->badge()->color('gray')->placeholder('Start'),
                Tables\Columns\TextColumn::make('to_status')->badge()->color('primary'),
                Tables\Columns\TextColumn::make('user.name')->label('Updated By')->placeholder('System'),
                Tables\Columns\IconColumn::make('notified_customer')->boolean()->label('Notified'),
                Tables\Columns\TextColumn::make('note')->limit(60),
            ])
            ->defaultSort('logged_at', 'desc');
    }
}
