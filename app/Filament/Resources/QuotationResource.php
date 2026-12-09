<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationResource\Pages;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Leads\Enums\QuotationStatus;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Services\QuotationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 5;

    /**
     * @return Builder<Quotation>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('quotations.view_any')) {
            $query->where(function (Builder $q) use ($user): void {
                $q->where('assigned_to', $user->id)->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Quotation Header')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('quote_number')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload(),
                    Forms\Components\Select::make('lead_id')->relationship('lead', 'name')->searchable()->preload(),
                    Forms\Components\TextInput::make('title')->required()->maxLength(255)->columnSpan(2),
                    Forms\Components\Select::make('status')->options(QuotationStatus::options())->default('draft')->required(),
                    Forms\Components\DatePicker::make('quote_date')->default(now())->required(),
                    Forms\Components\DatePicker::make('valid_until')->default(now()->addDays(7)),
                    Forms\Components\Select::make('currency')->options(['BDT' => 'BDT (৳)', 'USD' => 'USD ($)', 'SAR' => 'SAR'])->default('BDT')->required(),
                    Forms\Components\TextInput::make('exchange_rate')->numeric()->default(1)->required(),
                    Forms\Components\Select::make('assigned_to')->relationship('assignedStaff', 'name')->searchable()->preload()->default(fn () => Auth::id()),
                ]),

            Forms\Components\Section::make('Quoted Services')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->columns(5)
                        ->schema([
                            Forms\Components\Select::make('service_type')
                                ->options([
                                    'visa' => 'Visa Processing',
                                    'umrah' => 'Umrah Package',
                                    'tour' => 'Tour Package',
                                    'hotel' => 'Hotel Booking',
                                    'transport' => 'Transport',
                                    'ticket_entry' => 'Ticket Entry',
                                    'other' => 'Other',
                                ])
                                ->default('visa')
                                ->required(),
                            Forms\Components\TextInput::make('description')->required()->columnSpan(2),
                            Forms\Components\TextInput::make('quantity')->numeric()->default(1)->required(),
                            Forms\Components\TextInput::make('unit_price')->numeric()->default(0)->required(),
                            Forms\Components\TextInput::make('cost_price')->numeric()->default(0)->label('Internal Cost'),
                        ])
                        ->defaultItems(1)
                        ->orderColumn('sort_order'),
                ]),

            Forms\Components\Section::make('Totals & Terms')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('discount_amount')->numeric()->default(0),
                    Forms\Components\TextInput::make('tax_amount')->numeric()->default(0),
                    Forms\Components\TextInput::make('total_amount')->numeric()->disabled()->dehydrated(false),
                    Forms\Components\Textarea::make('terms')
                        ->default("1. Prices are subject to availability at confirmation.\n2. Visa issuance is at embassy discretion.")
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_number')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('customer.name')->placeholder('—')->searchable(),
                Tables\Columns\TextColumn::make('lead.name')->placeholder('—')->toggleable(),
                Tables\Columns\TextColumn::make('total_amount')->money(fn (Quotation $record): string => $record->currency)->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (QuotationStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('valid_until')->date()->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('convert_invoice')
                    ->label('To Invoice')
                    ->icon('heroicon-o-document-check')
                    ->color('primary')
                    ->visible(fn (Quotation $record): bool => $record->customer_id !== null && $record->status !== QuotationStatus::CONVERTED && (Auth::user()?->can('invoices.create') ?? false))
                    ->requiresConfirmation()
                    ->action(function (Quotation $record, AccountingService $accounting): void {
                        $invoice = $accounting->convertQuotationToInvoice($record);
                        Notification::make()->title("Created Invoice {$invoice->invoice_number}")->success()->send();
                    }),
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Quotation $record): string => route('quotations.pdf', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-oval-left-ellipsis')
                    ->color('success')
                    ->url(fn (Quotation $record): string => app(QuotationService::class)->whatsappShareUrl($record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotations::route('/'),
            'create' => Pages\CreateQuotation::route('/create'),
            'edit' => Pages\EditQuotation::route('/{record}/edit'),
        ];
    }
}
