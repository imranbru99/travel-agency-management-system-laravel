<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JournalEntryResource\Pages;
use App\Modules\Accounts\Models\JournalEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class JournalEntryResource extends Resource
{
    protected static ?string $model = JournalEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Double-Entry Journal';

    protected static ?int $navigationSort = 8;

    public static function canViewAny(): bool
    {
        return Auth::user()?->can('accounts.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_number')->badge()->searchable(),
                Tables\Columns\TextColumn::make('entry_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('description')->searchable()->limit(60),
                Tables\Columns\TextColumn::make('total_debit')->money('BDT')->label('Debit'),
                Tables\Columns\TextColumn::make('total_credit')->money('BDT')->label('Credit'),
                Tables\Columns\TextColumn::make('lines_count')->counts('lines')->label('Lines')->badge(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJournalEntries::route('/'),
        ];
    }
}
