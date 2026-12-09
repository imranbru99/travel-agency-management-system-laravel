<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class FamilyMembersRelationManager extends RelationManager
{
    protected static string $relationship = 'familyMembers';

    protected static ?string $title = 'Family / Group Members';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('member_customer_id')
                ->relationship('member', 'name')
                ->searchable()
                ->preload()
                ->required(),
            Forms\Components\Select::make('relationship')
                ->options([
                    'spouse' => 'Spouse',
                    'son' => 'Son',
                    'daughter' => 'Daughter',
                    'father' => 'Father',
                    'mother' => 'Mother',
                    'brother' => 'Brother',
                    'sister' => 'Sister',
                    'mahram' => 'Mahram',
                    'colleague' => 'Colleague',
                    'group_member' => 'Group Member',
                ])
                ->required(),
            Forms\Components\TextInput::make('notes')->maxLength(255),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member.name')->label('Member')->searchable(),
                Tables\Columns\TextColumn::make('member.phone')->label('Phone'),
                Tables\Columns\TextColumn::make('relationship')->badge(),
                Tables\Columns\TextColumn::make('notes'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
