<?php

namespace App\Filament\Resources\LeadResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Call / WhatsApp / Visit Log';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('channel')
                ->options(['call' => 'Phone Call', 'whatsapp' => 'WhatsApp', 'visit' => 'Office Visit', 'email' => 'Email', 'note' => 'Internal Note'])
                ->default('call')
                ->required(),
            Forms\Components\TextInput::make('summary')->required()->maxLength(255),
            Forms\Components\DateTimePicker::make('activity_at')->default(now())->required(),
            Forms\Components\Hidden::make('user_id')->default(fn () => Auth::id()),
            Forms\Components\Textarea::make('details')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('channel')->badge(),
                Tables\Columns\TextColumn::make('summary'),
                Tables\Columns\TextColumn::make('user.name')->label('Staff'),
                Tables\Columns\TextColumn::make('activity_at')->dateTime(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\DeleteAction::make()]);
    }
}
