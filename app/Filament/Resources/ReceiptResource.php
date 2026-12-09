<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReceiptResource\Pages;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\Receipt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReceiptResource extends Resource
{
    protected static ?string $model = Receipt::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Money Receipts';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('bank_account_id')->relationship('bankAccount', 'name')->searchable()->preload()->required(),
            Forms\Components\DatePicker::make('receipt_date')->default(now())->required(),
            Forms\Components\Select::make('payment_method')->options(PaymentMethod::options())->default('cash')->required(),
            Forms\Components\TextInput::make('amount')->numeric()->required(),
            Forms\Components\TextInput::make('reference_no')->label('Reference / TrxID'),
            Forms\Components\FileUpload::make('proof_path')->disk('private_vault')->directory('payment-proofs'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('receipt_number')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('receipt_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('payment_method')->badge()->color('info'),
                Tables\Columns\TextColumn::make('bankAccount.name')->label('Account'),
                Tables\Columns\TextColumn::make('amount')->money(fn (Receipt $record): string => $record->currency)->sortable(),
                Tables\Columns\TextColumn::make('reference_no')->toggleable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => $state === 'posted' ? 'success' : 'danger'),
            ])
            ->defaultSort('receipt_date', 'desc')
            ->actions([
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Receipt $record): string => route('receipts.pdf', $record))
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageReceipts::route('/'),
        ];
    }
}
