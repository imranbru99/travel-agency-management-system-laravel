<?php

namespace App\Filament\Resources\VisaFileResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicantsRelationManager extends RelationManager
{
    protected static string $relationship = 'applicants';

    protected static ?string $title = 'Applicants (Family / Group)';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload(),
            Forms\Components\TextInput::make('full_name')->required()->maxLength(255),
            Forms\Components\TextInput::make('relationship')->default('primary')->maxLength(50),
            Forms\Components\TextInput::make('passport_number')->maxLength(64),
            Forms\Components\DatePicker::make('passport_expiry_date'),
            Forms\Components\DatePicker::make('dob'),
            Forms\Components\TextInput::make('visa_number')->maxLength(100),
            Forms\Components\Select::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])->default('pending'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->searchable(),
                Tables\Columns\TextColumn::make('relationship')->badge(),
                Tables\Columns\TextColumn::make('passport_last4')->formatStateUsing(fn (?string $state): string => $state ? '••••'.$state : '—')->label('Passport'),
                Tables\Columns\TextColumn::make('passport_expiry_date')->date(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
