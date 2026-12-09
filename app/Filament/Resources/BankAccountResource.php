<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BankAccountResource\Pages;
use App\Modules\Accounts\Models\BankAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BankAccountResource extends Resource
{
    protected static ?string $model = BankAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Cash & Bank Books';

    protected static ?int $navigationSort = 7;

    public static function canViewAny(): bool
    {
        return Auth::user()?->can('accounts.view') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\Select::make('account_id')->relationship('account', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('type')->options(['cash' => 'Cash', 'bank' => 'Bank', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'card' => 'Card POS'])->required(),
            Forms\Components\TextInput::make('bank_name'),
            Forms\Components\TextInput::make('account_number'),
            Forms\Components\TextInput::make('opening_balance')->numeric()->default(0),
            Forms\Components\TextInput::make('current_balance')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('type')->badge()->color('info'),
                Tables\Columns\TextColumn::make('account_number')->toggleable(),
                Tables\Columns\TextColumn::make('opening_balance')->money('BDT'),
                Tables\Columns\TextColumn::make('current_balance')->money('BDT')->color('success')->weight('bold'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBankAccounts::route('/'),
        ];
    }
}
