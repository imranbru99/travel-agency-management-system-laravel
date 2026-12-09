<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotelBookingResource\Pages;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Hotels\Services\HotelBookingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class HotelBookingResource extends Resource
{
    protected static ?string $model = HotelBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Hotel Bookings';

    protected static ?int $navigationSort = 8;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Reservation Details (Manual Supplier Workflow)')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('booking_code')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('hotel_id')->relationship('hotel', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload()->label('Supplier / Hotel Agent'),
                    Forms\Components\TextInput::make('room_type')->default('Deluxe Double')->required(),
                    Forms\Components\TextInput::make('rooms_count')->numeric()->default(1)->minValue(1)->required(),
                    Forms\Components\Select::make('meal_plan')
                        ->options(['RO' => 'Room Only (RO)', 'BB' => 'Bed & Breakfast (BB)', 'HB' => 'Half Board (HB)', 'FB' => 'Full Board (FB)', 'AI' => 'All Inclusive (AI)'])
                        ->default('BB')
                        ->required(),
                    Forms\Components\DatePicker::make('check_in')->required(),
                    Forms\Components\DatePicker::make('check_out')->required(),
                    Forms\Components\TextInput::make('adults_count')->numeric()->default(2)->minValue(1),
                    Forms\Components\TextInput::make('children_count')->numeric()->default(0),
                    Forms\Components\TextInput::make('supplier_confirmation_no')->label('Supplier / Hotel Conf #'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'inquiry' => 'Inquiry',
                            'quoted' => 'Quoted',
                            'confirmed' => 'Confirmed (Awaiting Voucher)',
                            'voucher_issued' => 'Voucher Issued',
                            'checked_in' => 'Checked-In',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('confirmed')
                        ->required(),
                    Forms\Components\Select::make('assigned_to')->relationship('assignedStaff', 'name')->searchable()->preload()->default(fn () => Auth::id()),
                    Forms\Components\Textarea::make('special_requests')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Buying, Selling & Profit')
                ->columns(4)
                ->schema([
                    Forms\Components\Select::make('currency')->options(['BDT' => 'BDT (৳)', 'USD' => 'USD ($)', 'SAR' => 'SAR'])->default('BDT')->required(),
                    Forms\Components\TextInput::make('exchange_rate')->numeric()->default(1)->required(),
                    Forms\Components\TextInput::make('buying_price')->numeric()->prefix('৳')->required(),
                    Forms\Components\TextInput::make('selling_price')->numeric()->prefix('৳')->required(),
                    Forms\Components\TextInput::make('cancellation_charge')->numeric()->prefix('৳')->default(0),
                    Forms\Components\Textarea::make('notes')->columnSpan(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')->badge()->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hotel.name')->searchable()->limit(28),
                Tables\Columns\TextColumn::make('check_in')->date()->sortable(),
                Tables\Columns\TextColumn::make('nights')->suffix('N')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('supplier_confirmation_no')->label('Conf #')->placeholder('Pending'),
                Tables\Columns\TextColumn::make('selling_price')->money(fn (HotelBooking $r): string => $r->currency),
                Tables\Columns\TextColumn::make('profit_amount')->money(fn (HotelBooking $r): string => $r->currency)->color('success'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => match ($s) {
                    'voucher_issued', 'checked_in', 'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'warning',
                }),
            ])
            ->defaultSort('check_in', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'inquiry' => 'Inquiry', 'quoted' => 'Quoted', 'confirmed' => 'Confirmed', 'voucher_issued' => 'Voucher Issued', 'checked_in' => 'Checked-In', 'completed' => 'Completed', 'cancelled' => 'Cancelled',
                ]),
                Tables\Filters\Filter::make('upcoming_checkins')
                    ->label('Check-in Today / Tomorrow')
                    ->query(fn (Builder $q): Builder => $q->whereBetween('check_in', [now()->toDateString(), now()->addDay()->toDateString()])),
            ])
            ->actions([
                Tables\Actions\Action::make('issue_voucher')
                    ->label('Issue Voucher')
                    ->icon('heroicon-o-document-check')
                    ->color('success')
                    ->visible(fn (HotelBooking $r): bool => $r->voucher === null && $r->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->action(function (HotelBooking $record, HotelBookingService $service): void {
                        $voucher = $service->issueVoucherAndSyncFinance($record);
                        Notification::make()->title("Voucher {$voucher->voucher_number} issued & supplier payable synced")->success()->send();
                    }),
                Tables\Actions\Action::make('voucher_pdf')
                    ->label('Voucher PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (HotelBooking $r): bool => $r->voucher !== null)
                    ->url(fn (HotelBooking $r): string => route('hotels.voucher.pdf', $r->voucher))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('whatsapp_voucher')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-oval-left-ellipsis')
                    ->color('success')
                    ->visible(fn (HotelBooking $r): bool => $r->voucher !== null)
                    ->url(fn (HotelBooking $r): string => app(HotelBookingService::class)->whatsappVoucherUrl($r->voucher))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHotelBookings::route('/'),
            'create' => Pages\CreateHotelBooking::route('/create'),
            'edit' => Pages\EditHotelBooking::route('/{record}/edit'),
        ];
    }
}
