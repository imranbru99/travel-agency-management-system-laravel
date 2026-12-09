<?php

namespace App\Filament\Resources\TourPackageResource\RelationManagers;

use App\Modules\Packages\Models\TourDeparture;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DeparturesRelationManager extends RelationManager
{
    protected static string $relationship = 'departures';

    protected static ?string $title = 'Departures & Seat Availability';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('departure_date')->required(),
            Forms\Components\DatePicker::make('return_date'),
            Forms\Components\TextInput::make('total_seats')->numeric()->default(20)->required(),
            Forms\Components\TextInput::make('override_price')->numeric()->prefix('৳'),
            Forms\Components\Select::make('status')->options(['open' => 'Open', 'filling_fast' => 'Filling Fast', 'sold_out' => 'Sold Out', 'closed' => 'Closed'])->default('open'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('departure_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('total_seats'),
                Tables\Columns\TextColumn::make('booked_seats'),
                Tables\Columns\TextColumn::make('seats_left')->getStateUsing(fn (TourDeparture $r): int => $r->seatsLeft())->badge()->color('success'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
