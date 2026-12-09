<?php

namespace App\Filament\Resources\UmrahGroupResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RoomsRelationManager extends RelationManager
{
    protected static string $relationship = 'rooms';

    protected static ?string $title = 'Hotel Rooms Inventory';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('city')->options(['makkah' => 'Makkah', 'madinah' => 'Madinah'])->required(),
            Forms\Components\TextInput::make('room_number')->required()->maxLength(32),
            Forms\Components\Select::make('sharing_type')->options(['quad' => 'Quad', 'triple' => 'Triple', 'double' => 'Double', 'single' => 'Single'])->default('quad')->required(),
            Forms\Components\TextInput::make('capacity')->numeric()->default(4)->required(),
            Forms\Components\Select::make('gender_rule')->options(['family' => 'Family / Mixed Mahram', 'male' => 'Male Only', 'female' => 'Female Only'])->default('family')->required(),
            Forms\Components\TextInput::make('hotel_name'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city')->badge()->color(fn (string $s): string => $s === 'makkah' ? 'success' : 'info'),
                Tables\Columns\TextColumn::make('room_number')->searchable(),
                Tables\Columns\TextColumn::make('sharing_type')->badge(),
                Tables\Columns\TextColumn::make('gender_rule')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('capacity'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
