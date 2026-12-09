<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupportTicketResource\Pages;
use App\Modules\Website\Models\SupportTicket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationIcon = 'heroicon-o-lifebuoy';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?string $navigationLabel = 'Customer Support Tickets';

    protected static ?int $navigationSort = 8;

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('customers.view') || $user->can('customers.view_any'));
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('subject')->disabled()->columnSpanFull(),
            Forms\Components\Textarea::make('message')->disabled()->columnSpanFull(),
            Forms\Components\Textarea::make('admin_reply')->label('Staff Reply')->required()->columnSpanFull(),
            Forms\Components\Select::make('status')->options(['open' => 'Open', 'replied' => 'Replied', 'closed' => 'Closed'])->default('replied'),
            Forms\Components\Hidden::make('replied_by')->default(fn () => Auth::id()),
            Forms\Components\Hidden::make('replied_at')->default(fn () => now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')->badge()->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable(),
                Tables\Columns\TextColumn::make('subject')->limit(40),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => match ($s) {
                    'replied' => 'success', 'closed' => 'gray', default => 'warning',
                }),
                Tables\Columns\TextColumn::make('created_at')->since(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([Tables\Actions\EditAction::make()->label('Reply')]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSupportTickets::route('/')];
    }
}
