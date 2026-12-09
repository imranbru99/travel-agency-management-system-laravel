<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmrahPassengerResource\Pages;
use App\Filament\Resources\UmrahPassengerResource\RelationManagers;
use App\Modules\Umrah\Models\UmrahPassenger;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UmrahPassengerResource extends Resource
{
    protected static ?string $model = UmrahPassenger::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Umrah Passengers';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Pilgrim Enrollment')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('passenger_code')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('umrah_group_id')->relationship('group', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('sharing_type')->options(['quad' => 'Quad', 'triple' => 'Triple', 'double' => 'Double', 'single' => 'Single', 'child' => 'Child', 'infant' => 'Infant'])->default('quad')->required(),
                    Forms\Components\Select::make('gender')->options(['male' => 'Male', 'female' => 'Female'])->default('male')->required(),
                    Forms\Components\TextInput::make('mahram_name'),
                    Forms\Components\TextInput::make('mahram_relationship'),
                    Forms\Components\TextInput::make('passport_number')->maxLength(64),
                    Forms\Components\DatePicker::make('passport_expiry_date'),
                    Forms\Components\TextInput::make('bus_seat_no'),
                    Forms\Components\Select::make('visa_status')->options(['pending' => 'Pending', 'submitted' => 'Submitted', 'issued' => 'Issued', 'rejected' => 'Rejected'])->default('pending'),
                    Forms\Components\Select::make('ticket_status')->options(['pending' => 'Pending', 'issued' => 'Issued'])->default('pending'),
                    Forms\Components\Select::make('status')->options(['registered' => 'Registered', 'confirmed' => 'Confirmed', 'ready' => 'Ready', 'travelled' => 'Travelled', 'cancelled' => 'Cancelled'])->default('registered'),
                    Forms\Components\Toggle::make('kit_issued')->label('Ihram / Bag Kit Issued'),
                ]),
            Forms\Components\Section::make('Document Checklist')
                ->columns(5)
                ->schema([
                    Forms\Components\Toggle::make('doc_passport_collected')->label('Passport'),
                    Forms\Components\Toggle::make('doc_photos_collected')->label('Photos'),
                    Forms\Components\Toggle::make('doc_vaccine_collected')->label('Vaccine Cert'),
                    Forms\Components\Toggle::make('doc_visa_copy')->label('Visa Copy'),
                    Forms\Components\Toggle::make('doc_ticket_copy')->label('Ticket Copy'),
                ]),
            Forms\Components\Section::make('Pricing & Dues')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('package_price')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('discount_amount')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('cost_price')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('due_amount')->numeric()->prefix('৳')->disabled()->dehydrated(false),
                    Forms\Components\Textarea::make('vaccine_notes')->label('Vaccination / Mobility Notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('passenger_code')->badge()->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('group.name')->limit(25)->sortable(),
                Tables\Columns\TextColumn::make('sharing_type')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('makkahRoom.room_number')->label('Makkah Rm')->placeholder('—'),
                Tables\Columns\TextColumn::make('madinahRoom.room_number')->label('Madinah Rm')->placeholder('—'),
                Tables\Columns\TextColumn::make('doc_completion_percent')->suffix('%')->label('Docs')->badge()->color(fn (int $s): string => $s === 100 ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('net_price')->money('BDT')->toggleable(),
                Tables\Columns\TextColumn::make('due_amount')->money('BDT')->color(fn (UmrahPassenger $r): string => (float) $r->due_amount > 0 ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('visa_status')->badge(),
            ])
            ->actions([
                Tables\Actions\Action::make('id_card')
                    ->label('ID Card PDF')
                    ->icon('heroicon-o-identification')
                    ->url(fn (UmrahPassenger $r): string => route('umrah.passenger.id-card', $r))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\InstallmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUmrahPassengers::route('/'),
            'create' => Pages\CreateUmrahPassenger::route('/create'),
            'edit' => Pages\EditUmrahPassenger::route('/{record}/edit'),
        ];
    }
}
