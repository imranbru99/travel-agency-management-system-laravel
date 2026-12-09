<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoginHistoryResource\Pages;
use App\Modules\System\Models\LoginHistory;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class LoginHistoryResource extends Resource
{
    protected static ?string $model = LoginHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-finger-print';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Login History';

    protected static ?int $navigationSort = 21;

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
                Tables\Columns\TextColumn::make('logged_in_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('ip_address')->searchable(),
                Tables\Columns\IconColumn::make('successful')->boolean(),
                Tables\Columns\TextColumn::make('user_agent')->limit(45),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListLoginHistories::route('/')];
    }
}
