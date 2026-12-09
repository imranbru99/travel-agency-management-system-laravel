<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Services\AccountingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-bangladeshi';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'invoice_number';

    /**
     * @return Builder<Invoice>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('invoices.view_any')) {
            $query->where(function (Builder $q) use ($user): void {
                $q->where('assigned_to', $user->id)->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Invoice Header')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('invoice_number')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('service_type')
                        ->options([
                            'visa' => 'Visa Processing',
                            'umrah' => 'Umrah',
                            'tour' => 'Tour Package',
                            'hotel' => 'Hotel Booking',
                            'ticket_entry' => 'Ticket Entry',
                            'multi' => 'Multi-Service',
                            'other' => 'Other',
                        ])
                        ->default('multi')
                        ->required(),
                    Forms\Components\DatePicker::make('invoice_date')->default(now())->required(),
                    Forms\Components\DatePicker::make('due_date')->default(now()->addDays(7)),
                    Forms\Components\Select::make('currency')->options(['BDT' => 'BDT (৳)', 'USD' => 'USD ($)', 'SAR' => 'SAR'])->default('BDT')->required(),
                    Forms\Components\TextInput::make('exchange_rate')->numeric()->default(1)->required(),
                    Forms\Components\Select::make('status')->options(InvoiceStatus::options())->default('sent')->required(),
                    Forms\Components\Select::make('assigned_to')->relationship('assignedStaff', 'name')->searchable()->preload()->default(fn () => Auth::id()),
                ]),

            Forms\Components\Section::make('Line Items')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->columns(6)
                        ->schema([
                            Forms\Components\Select::make('service_type')
                                ->options([
                                    'visa' => 'Visa',
                                    'umrah' => 'Umrah',
                                    'tour' => 'Tour',
                                    'hotel' => 'Hotel',
                                    'ticket_entry' => 'Ticket',
                                    'other' => 'Other',
                                ])
                                ->default('visa')
                                ->required(),
                            Forms\Components\TextInput::make('description')->required()->columnSpan(2),
                            Forms\Components\TextInput::make('quantity')->numeric()->default(1)->required(),
                            Forms\Components\TextInput::make('unit_price')->numeric()->default(0)->required(),
                            Forms\Components\TextInput::make('cost_price')->numeric()->default(0)->label('Cost'),
                        ])
                        ->defaultItems(1)
                        ->orderColumn('sort_order'),
                ]),

            Forms\Components\Section::make('Summary')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('discount_amount')->numeric()->default(0),
                    Forms\Components\TextInput::make('tax_amount')->numeric()->default(0),
                    Forms\Components\TextInput::make('total_amount')->disabled()->dehydrated(false),
                    Forms\Components\TextInput::make('due_amount')->disabled()->dehydrated(false),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('service_type')->badge()->color('info'),
                Tables\Columns\TextColumn::make('invoice_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('total_amount')->money(fn (Invoice $record): string => $record->currency)->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->money(fn (Invoice $record): string => $record->currency)->color('success'),
                Tables\Columns\TextColumn::make('due_amount')->money(fn (Invoice $record): string => $record->currency)->color(fn (Invoice $record): string => (float) $record->due_amount > 0 ? 'danger' : 'gray'),
                Tables\Columns\TextColumn::make('profit_amount')->money(fn (Invoice $record): string => $record->currency)->toggleable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (InvoiceStatus $state): string => $state->color()),
            ])
            ->defaultSort('invoice_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(InvoiceStatus::options()),
                Tables\Filters\SelectFilter::make('service_type')->options([
                    'visa' => 'Visa', 'umrah' => 'Umrah', 'tour' => 'Tour', 'hotel' => 'Hotel', 'ticket_entry' => 'Ticket', 'multi' => 'Multi',
                ]),
            ])
            ->actions([
                Tables\Actions\Action::make('receive_payment')
                    ->label('Receive')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (Invoice $record): bool => (float) $record->due_amount > 0 && (Auth::user()?->can('receipts.create') ?? false))
                    ->form([
                        Forms\Components\TextInput::make('amount')->numeric()->required()->default(fn (Invoice $record) => $record->due_amount),
                        Forms\Components\Select::make('payment_method')->options(PaymentMethod::options())->default('cash')->required(),
                        Forms\Components\Select::make('bank_account_id')
                            ->label('Cash / Bank / MFS Account')
                            ->options(fn (): array => BankAccount::query()->where('is_active', true)->pluck('name', 'id')->all())
                            ->required(),
                        Forms\Components\TextInput::make('reference_no')->label('TrxID / Cheque / Ref'),
                        Forms\Components\DatePicker::make('receipt_date')->default(now())->required(),
                    ])
                    ->action(function (Invoice $record, array $data, AccountingService $accounting): void {
                        $receipt = $accounting->recordReceipt([
                            'customer_id' => $record->customer_id,
                            'bank_account_id' => $data['bank_account_id'],
                            'receipt_date' => $data['receipt_date'],
                            'payment_method' => $data['payment_method'],
                            'reference_no' => $data['reference_no'] ?? null,
                            'currency' => $record->currency,
                            'exchange_rate' => $record->exchange_rate,
                            'amount' => $data['amount'],
                        ], [$record->id => $data['amount']]);

                        Notification::make()->title("Receipt {$receipt->receipt_number} posted")->success()->send();
                    }),
                Tables\Actions\Action::make('credit_note')
                    ->label('Refund/CN')
                    ->icon('heroicon-o-receipt-refund')
                    ->color('warning')
                    ->visible(fn (Invoice $record): bool => $record->status !== InvoiceStatus::VOID)
                    ->form([
                        Forms\Components\TextInput::make('amount')->numeric()->required(),
                        Forms\Components\Textarea::make('reason')->required(),
                    ])
                    ->action(function (Invoice $record, array $data, AccountingService $accounting): void {
                        $cn = $accounting->issueCreditNote($record, (string) $data['amount'], (string) $data['reason']);
                        Notification::make()
                            ->title($cn->status === 'applied' ? "Credit Note {$cn->credit_note_number} applied" : "Refund {$cn->credit_note_number} submitted for Manager/Owner approval")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Invoice $record): string => route('invoices.pdf', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
