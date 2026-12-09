<?php

namespace App\Filament\Resources\TourPackageResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItineraryDaysRelationManager extends RelationManager
{
    protected static string $relationship = 'itineraryDays';

    protected static ?string $title = 'Day-Wise Itinerary Builder';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('day_number')->numeric()->required(),
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\TextInput::make('title_bn')->label('Title (Bangla)'),
            Forms\Components\TextInput::make('meals')->placeholder('Breakfast, Lunch'),
            Forms\Components\TextInput::make('hotel_name'),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\Textarea::make('activities')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_number')->label('Day')->badge()->sortable(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('meals'),
                Tables\Columns\TextColumn::make('hotel_name'),
            ])
            ->defaultSort('day_number')
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
