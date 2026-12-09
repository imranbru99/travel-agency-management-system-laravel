<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourBookingResource\Pages;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\Packages\Services\TourService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TourBookingResource extends Resource
{
    protected static ?string $model = TourBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Tour Bookings';

    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Booking Details')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('booking_code')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('tour_package_id')->relationship('package', 'title')->searchable()->preload()->required(),
                    Forms\Components\Select::make('tour_departure_id')->relationship('departure', 'departure_date')->searchable()->preload(),
                    Forms\Components\DatePicker::make('travel_date')->default(now()->addDays(20))->required(),
                    Forms\Components\TextInput::make('adults_count')->numeric()->default(2)->minValue(1)->required(),
                    Forms\Components\TextInput::make('children_count')->numeric()->default(0)->minValue(0),
                    Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload()->label('DMC / Operator'),
                    Forms\Components\Select::make('assigned_to')->relationship('assignedStaff', 'name')->searchable()->preload()->default(fn () => Auth::id()),
                    Forms\Components\Select::make('status')->options(['inquiry' => 'Inquiry', 'pending_confirmation' => 'Pending Confirmation', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])->default('pending_confirmation'),
                ]),
            Forms\Components\Section::make('Pricing & Supplier Costs (BDT)')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('base_amount')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('addons_amount')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('discount_amount')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('tax_amount')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('supplier_cost_hotel')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('supplier_cost_transport')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('supplier_cost_guide')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('supplier_cost_activities')->numeric()->prefix('৳')->default(0),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')->badge()->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('package.title')->limit(30),
                Tables\Columns\TextColumn::make('travel_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('adults_count')->label('Pax')->formatStateUsing(fn (TourBooking $r): string => "{$r->adults_count}A / {$r->children_count}C"),
                Tables\Columns\TextColumn::make('total_amount')->money('BDT')->sortable(),
                Tables\Columns\TextColumn::make('profit_amount')->money('BDT')->color('success'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => match ($s) {
                    'confirmed', 'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'warning',
                }),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Confirm & Invoice')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (TourBooking $r): bool => $r->status !== 'confirmed' && $r->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->action(function (TourBooking $record, TourService $service): void {
                        $service->calculateAndConfirm($record, true);
                        Notification::make()->title("Booking {$record->booking_code} confirmed & invoiced")->success()->send();
                    }),
                Tables\Actions\Action::make('voucher')
                    ->label('Voucher PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (TourBooking $r): string => route('tours.booking.voucher', $r))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourBookings::route('/'),
            'create' => Pages\CreateTourBooking::route('/create'),
            'edit' => Pages\EditTourBooking::route('/{record}/edit'),
        ];
    }
}
