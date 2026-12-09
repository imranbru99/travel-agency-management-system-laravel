<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FollowUpResource\Pages;
use App\Modules\Leads\Models\FollowUp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class FollowUpResource extends Resource
{
    protected static ?string $model = FollowUp::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?int $navigationSort = 4;

    /**
     * @return Builder<FollowUp>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('follow_ups.view_any')) {
            $query->where('assigned_to', $user->id);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('lead_id')->relationship('lead', 'name')->searchable()->preload(),
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload(),
            Forms\Components\Select::make('assigned_to')->relationship('assignedStaff', 'name')->searchable()->preload()->default(fn () => Auth::id()),
            Forms\Components\Select::make('channel')
                ->options(['call' => 'Phone Call', 'whatsapp' => 'WhatsApp', 'visit' => 'Visit', 'email' => 'Email'])
                ->default('call')
                ->required(),
            Forms\Components\TextInput::make('subject')->required()->maxLength(255)->columnSpanFull(),
            Forms\Components\DateTimePicker::make('due_at')->required(),
            Forms\Components\Select::make('status')
                ->options(['pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])
                ->default('pending')
                ->required(),
            Forms\Components\Textarea::make('outcome_notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lead.name')->label('Lead')->placeholder('—'),
                Tables\Columns\TextColumn::make('customer.name')->label('Customer')->placeholder('—'),
                Tables\Columns\TextColumn::make('channel')->badge(),
                Tables\Columns\TextColumn::make('due_at')
                    ->dateTime()
                    ->sortable()
                    ->color(fn (FollowUp $record): string => $record->isOverdue() ? 'danger' : 'gray'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'cancelled' => 'gray',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('assignedStaff.name')->label('Staff'),
            ])
            ->defaultSort('due_at', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(['pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled']),
                Tables\Filters\Filter::make('overdue')
                    ->query(fn (Builder $q): Builder => $q->where('status', 'pending')->where('due_at', '<', now())),
            ])
            ->actions([
                Tables\Actions\Action::make('complete')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (FollowUp $record): bool => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('outcome_notes')->label('Call / Follow-up Outcome')->required(),
                    ])
                    ->action(function (FollowUp $record, array $data): void {
                        $record->update([
                            'status' => 'completed',
                            'completed_at' => now(),
                            'outcome_notes' => $data['outcome_notes'],
                        ]);
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageFollowUps::route('/'),
        ];
    }
}
