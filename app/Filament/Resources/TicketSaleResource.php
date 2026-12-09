<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketSaleResource\Pages;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Tickets\Models\TicketSale;
use App\Modules\Tickets\Services\TicketSaleService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TicketSaleResource extends Resource
{
    protected static ?string $model = TicketSale::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Ticket Sales Entry (Manual)';

    protected static ?int $navigationSort = 9;

    public static function shouldRegisterNavigation(): bool
    {
        return app(SettingsService::class)->ticketSalesEnabled()
            && (Auth::user()?->can('ticket_sales.view') || Auth::user()?->can('ticket_sales.view_any'));
    }

    public static function canViewAny(): bool
    {
        return app(SettingsService::class)->ticketSalesEnabled()
            && (Auth::user()?->can('ticket_sales.view') || Auth::user()?->can('ticket_sales.view_any'));
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('airline_id')->relationship('airline', 'name')->searchable()->preload(),
            Forms\Components\TextInput::make('route')->required()->placeholder('DAC-DXB-DAC'),
            Forms\Components\DatePicker::make('travel_date')->required(),
            Forms\Components\TextInput::make('pnr_text')->label('PNR (Text)'),
            Forms\Components\TextInput::make('ticket_number_text')->label('Ticket Number (Text)'),
            Forms\Components\Textarea::make('passenger_names')->required()->columnSpanFull(),
            Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload()->label('External Portal / Supplier'),
            Forms\Components\TextInput::make('cost_price')->numeric()->prefix('৳')->required(),
            Forms\Components\TextInput::make('sale_price')->numeric()->prefix('৳')->required(),
            Forms\Components\Select::make('payment_status')->options(['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid'])->default('unpaid'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_code')->badge()->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable(),
                Tables\Columns\TextColumn::make('airline.name')->placeholder('—'),
                Tables\Columns\TextColumn::make('route')->badge()->color('info'),
                Tables\Columns\TextColumn::make('travel_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('pnr_text')->label('PNR')->searchable(),
                Tables\Columns\TextColumn::make('cost_price')->money('BDT')->toggleable(),
                Tables\Columns\TextColumn::make('sale_price')->money('BDT'),
                Tables\Columns\TextColumn::make('profit_amount')->money('BDT')->color('success'),
                Tables\Columns\TextColumn::make('payment_status')->badge(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('post_accounts')
                    ->label('Sync Accounts')
                    ->icon('heroicon-o-calculator')
                    ->color('success')
                    ->visible(fn (TicketSale $r): bool => $r->invoice_id === null)
                    ->action(function (TicketSale $record, TicketSaleService $service): void {
                        $service->postToAccounts($record);
                        Notification::make()->title("Synced {$record->entry_code} to Invoice & Supplier Payable")->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTicketSales::route('/'),
        ];
    }
}
