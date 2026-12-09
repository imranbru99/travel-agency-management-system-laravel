<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Services\CustomerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * @return Builder<Customer>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('customers.view_any')) {
            $query->where(function (Builder $q) use ($user): void {
                $q->where('assigned_to', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identity & Contact')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('type')
                        ->options(['individual' => 'Individual', 'corporate' => 'Corporate'])
                        ->default('individual')
                        ->live()
                        ->required(),
                    Forms\Components\TextInput::make('company_name')
                        ->visible(fn (Forms\Get $get): bool => $get('type') === 'corporate')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('customer_code')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Auto-generated'),
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('name_bn')->label('Name (Bangla)')->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(32)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, ?Customer $record): void {
                            if (blank($state)) {
                                return;
                            }
                            $dupes = app(CustomerService::class)->findDuplicates($state, null, $record?->id);
                            if ($dupes->isNotEmpty()) {
                                Notification::make()
                                    ->title('Potential Duplicate Phone Detected')
                                    ->body('Matches existing customer: '.$dupes->pluck('name')->implode(', '))
                                    ->warning()
                                    ->send();
                            }
                        }),
                    Forms\Components\TextInput::make('whatsapp')->tel()->maxLength(32),
                    Forms\Components\TextInput::make('email')->email()->maxLength(255),
                    Forms\Components\Select::make('gender')
                        ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other']),
                    Forms\Components\DatePicker::make('dob')->label('Date of Birth'),
                    Forms\Components\TextInput::make('city')->default('Dhaka')->maxLength(100),
                    Forms\Components\Select::make('assigned_to')
                        ->relationship('assignedStaff', 'name')
                        ->searchable()
                        ->preload()
                        ->default(fn () => Auth::id()),
                    Forms\Components\Textarea::make('address')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Passport & National ID (Encrypted Storage)')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('nid_number')->label('NID Number')->maxLength(64),
                    Forms\Components\TextInput::make('passport_number')
                        ->label('Passport Number')
                        ->maxLength(64)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, ?Customer $record): void {
                            if (blank($state)) {
                                return;
                            }
                            $dupes = app(CustomerService::class)->findDuplicates(null, $state, $record?->id);
                            if ($dupes->isNotEmpty()) {
                                Notification::make()
                                    ->title('Duplicate Passport Number Detected')
                                    ->body('Matches existing customer: '.$dupes->pluck('name')->implode(', '))
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Forms\Components\TextInput::make('passport_issue_place')->maxLength(100),
                    Forms\Components\DatePicker::make('passport_issue_date'),
                    Forms\Components\DatePicker::make('passport_expiry_date'),
                    Forms\Components\FileUpload::make('photo')
                        ->image()
                        ->directory('customers/photos')
                        ->disk('public'),
                ]),

            Forms\Components\Section::make('Emergency Contact & CRM Metadata')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('emergency_contact_name')->maxLength(150),
                    Forms\Components\TextInput::make('emergency_contact_phone')->tel()->maxLength(32),
                    Forms\Components\TextInput::make('source')->maxLength(50),
                    Forms\Components\TagsInput::make('tags')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_code')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('type')->badge()->color(fn (string $state): string => $state === 'corporate' ? 'info' : 'gray'),
                Tables\Columns\TextColumn::make('passport_last4')
                    ->label('Passport')
                    ->formatStateUsing(fn (?string $state): string => $state ? '••••'.$state : '—'),
                Tables\Columns\TextColumn::make('passport_expiry_date')
                    ->date()
                    ->color(fn (?Customer $record): string => $record && $record->hasExpiringPassport() ? 'danger' : 'gray'),
                Tables\Columns\TextColumn::make('assignedStaff.name')->label('Staff')->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->date()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(['individual' => 'Individual', 'corporate' => 'Corporate']),
                Tables\Filters\Filter::make('expiring_passport')
                    ->label('Passport Expiring (<6 months)')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('passport_expiry_date')->where('passport_expiry_date', '<=', now()->addMonths(6))),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DocumentsRelationManager::class,
            RelationManagers\FamilyMembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
