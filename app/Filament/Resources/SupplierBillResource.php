<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierBillResource\Pages;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Suppliers\Models\SupplierBill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SupplierBillResource extends Resource
{
    protected static ?string $model = SupplierBill::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Supplier Bills & Payables';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('service_type')
                ->options(['hotel' => 'Hotel', 'umrah' => 'Umrah', 'visa' => 'Visa', 'tour' => 'Tour', 'ticket_entry' => 'Ticket', 'other' => 'Other'])
                ->default('hotel')
                ->required(),
            Forms\Components\TextInput::make('reference_no')->label('Supplier Invoice / Conf #'),
            Forms\Components\DatePicker::make('bill_date')->default(now())->required(),
            Forms\Components\DatePicker::make('due_date')->default(now()->addDays(15)),
            Forms\Components\Select::make('currency')->options(['BDT' => 'BDT', 'SAR' => 'SAR', 'USD' => 'USD'])->default('BDT')->required(),
            Forms\Components\TextInput::make('exchange_rate')->numeric()->default(1)->required(),
            Forms\Components\TextInput::make('amount')->numeric()->required(),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bill_number')->badge()->searchable(),
                Tables\Columns\TextColumn::make('supplier.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('service_type')->badge()->color('info'),
                Tables\Columns\TextColumn::make('bill_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('amount')->money(fn (SupplierBill $r): string => $r->currency),
                Tables\Columns\TextColumn::make('paid_amount')->money(fn (SupplierBill $r): string => $r->currency)->color('success'),
                Tables\Columns\TextColumn::make('due_amount')->money(fn (SupplierBill $r): string => $r->currency)->color('danger'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'partial' => 'warning',
                    'overdue' => 'danger',
                    default => 'info',
                }),
            ])
            ->defaultSort('bill_date', 'desc')
            ->actions([
                Tables\Actions\Action::make('pay')
                    ->label('Pay Supplier')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->visible(fn (SupplierBill $record): bool => (float) $record->due_amount > 0)
                    ->form([
                        Forms\Components\TextInput::make('amount')->numeric()->required()->default(fn (SupplierBill $r) => $r->due_amount),
                        Forms\Components\Select::make('payment_method')->options(PaymentMethod::options())->default('bank')->required(),
                        Forms\Components\Select::make('bank_account_id')
                            ->label('Pay From Account')
                            ->options(fn (): array => BankAccount::query()->where('is_active', true)->pluck('name', 'id')->all())
                            ->required(),
                        Forms\Components\DatePicker::make('payment_date')->default(now())->required(),
                        Forms\Components\TextInput::make('reference_no')->label('Transfer Ref'),
                    ])
                    ->action(function (SupplierBill $record, array $data, AccountingService $accounting): void {
                        $payment = $accounting->recordSupplierPayment([
                            'supplier_id' => $record->supplier_id,
                            'supplier_bill_id' => $record->id,
                            'bank_account_id' => $data['bank_account_id'],
                            'payment_date' => $data['payment_date'],
                            'payment_method' => $data['payment_method'],
                            'reference_no' => $data['reference_no'] ?? null,
                            'currency' => $record->currency,
                            'exchange_rate' => $record->exchange_rate,
                            'amount' => $data['amount'],
                        ]);

                        Notification::make()->title("Payment {$payment->payment_number} recorded")->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSupplierBills::route('/'),
        ];
    }
}
