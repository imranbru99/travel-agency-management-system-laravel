<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Activity Audit Log';

    protected static ?int $navigationSort = 20;

    public static function canViewAny(): bool
    {
        return Auth::user()?->can('activity_logs.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('event')->badge()->color(fn (?string $s): string => match ($s) {
                    'created' => 'success', 'updated' => 'info', 'deleted' => 'danger', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('subject_type')->formatStateUsing(fn (?string $s): string => $s ? class_basename($s) : '—')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('subject_id')->label('ID'),
                Tables\Columns\TextColumn::make('description')->searchable()->limit(50),
                Tables\Columns\TextColumn::make('causer.name')->label('User')->placeholder('System'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('event')->options(['created' => 'Created', 'updated' => 'Updated', 'deleted' => 'Deleted']),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListActivityLogs::route('/')];
    }
}
