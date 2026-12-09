<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Filament\Resources\LeadResource\RelationManagers;
use App\Modules\Leads\Enums\LeadSource;
use App\Modules\Leads\Enums\LeadStatus;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Services\LeadService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-funnel';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * @return Builder<Lead>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('leads.view_any')) {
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
            Forms\Components\Section::make('Lead Details')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('lead_code')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('phone')->tel()->required()->maxLength(32),
                    Forms\Components\TextInput::make('whatsapp')->tel()->maxLength(32),
                    Forms\Components\TextInput::make('email')->email()->maxLength(255),
                    Forms\Components\Select::make('source')->options(LeadSource::options())->default('walk_in')->required(),
                    Forms\Components\Select::make('interested_service')
                        ->options([
                            'umrah' => 'Umrah Package',
                            'visa' => 'Visa Processing',
                            'tour_package' => 'Tour Package',
                            'hotel' => 'Hotel Booking',
                            'air_ticket_inquiry' => 'Air Ticket Inquiry',
                            'other' => 'Other',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('destination')->maxLength(150),
                    Forms\Components\TextInput::make('budget')->numeric()->prefix('৳'),
                    Forms\Components\DatePicker::make('travel_date'),
                    Forms\Components\TextInput::make('travelers_count')->numeric()->default(1)->minValue(1),
                    Forms\Components\Select::make('status')->options(LeadStatus::options())->default('new')->live()->required(),
                    Forms\Components\TextInput::make('lost_reason')
                        ->visible(fn (Forms\Get $get): bool => $get('status') === LeadStatus::LOST->value)
                        ->maxLength(255),
                    Forms\Components\Select::make('assigned_to')
                        ->relationship('assignedStaff', 'name')
                        ->searchable()
                        ->preload()
                        ->default(fn () => Auth::id()),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lead_code')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('source')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('interested_service')->badge()->color('info'),
                Tables\Columns\TextColumn::make('destination')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('budget')->money('BDT')->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (LeadStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('assignedStaff.name')->label('Agent')->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(LeadStatus::options()),
                Tables\Filters\SelectFilter::make('source')->options(LeadSource::options()),
                Tables\Filters\SelectFilter::make('interested_service')->options([
                    'umrah' => 'Umrah',
                    'visa' => 'Visa',
                    'tour_package' => 'Tour Package',
                    'hotel' => 'Hotel',
                    'air_ticket_inquiry' => 'Air Ticket Inquiry',
                ]),
            ])
            ->actions([
                Tables\Actions\Action::make('convert')
                    ->label('Convert')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('success')
                    ->visible(fn (Lead $record): bool => $record->converted_customer_id === null)
                    ->requiresConfirmation()
                    ->action(function (Lead $record, LeadService $service): void {
                        $customer = $service->convertToCustomer($record);
                        Notification::make()
                            ->title("Converted to Customer {$customer->customer_code}")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ActivitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
