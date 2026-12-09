<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmrahGroupResource\Pages;
use App\Filament\Resources\UmrahGroupResource\RelationManagers;
use App\Modules\Umrah\Models\UmrahGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UmrahGroupResource extends Resource
{
    protected static ?string $model = UmrahGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Umrah Groups';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Group Schedule & Leadership')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('group_code')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                    Forms\Components\Select::make('umrah_package_id')->relationship('package', 'name')->searchable()->preload()->required(),
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\DatePicker::make('departure_date')->required(),
                    Forms\Components\DatePicker::make('return_date')->required(),
                    Forms\Components\TextInput::make('seat_count')->numeric()->default(40)->required(),
                    Forms\Components\TextInput::make('guide_name'),
                    Forms\Components\TextInput::make('guide_phone')->tel(),
                    Forms\Components\Select::make('visa_batch_status')
                        ->options(['pending' => 'Pending', 'submitted' => 'Submitted', 'partially_issued' => 'Partially Issued', 'all_issued' => 'All Issued'])
                        ->default('pending'),
                    Forms\Components\Select::make('status')
                        ->options(['open' => 'Open', 'confirmed' => 'Confirmed', 'departed' => 'Departed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])
                        ->default('open'),
                ]),
            Forms\Components\Section::make('Flight PNR, Hotels & Vendor')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('makkah_hotel_confirmation'),
                    Forms\Components\TextInput::make('madinah_hotel_confirmation'),
                    Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload(),
                    Forms\Components\TextInput::make('total_supplier_cost')->numeric()->prefix('৳')->default(0),
                    Forms\Components\Textarea::make('flight_pnr_text')->label('Flight PNR / Reference (Manual Text)')->columnSpan(2),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('group_code')->badge()->searchable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('package.name')->limit(30),
                Tables\Columns\TextColumn::make('departure_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('passengers_count')->counts('passengers')->label('Pilgrims')->badge()->color('info'),
                Tables\Columns\TextColumn::make('seats_left')->label('Seats Left')->getStateUsing(fn (UmrahGroup $r): int => $r->seatsRemaining())->badge()->color('success'),
                Tables\Columns\TextColumn::make('visa_batch_status')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => $s === 'open' ? 'success' : 'info'),
            ])
            ->defaultSort('departure_date')
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('manifest')
                        ->label('Manifest PDF')
                        ->icon('heroicon-o-document-text')
                        ->url(fn (UmrahGroup $r): string => route('umrah.group.manifest', $r))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('rooming_pdf')
                        ->label('Rooming List PDF')
                        ->icon('heroicon-o-home-modern')
                        ->url(fn (UmrahGroup $r): string => route('umrah.group.rooming.pdf', $r))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('rooming_csv')
                        ->label('Rooming CSV / Excel')
                        ->icon('heroicon-o-table-cells')
                        ->url(fn (UmrahGroup $r): string => route('umrah.group.rooming.csv', $r)),
                    Tables\Actions\EditAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\RoomsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUmrahGroups::route('/'),
            'create' => Pages\CreateUmrahGroup::route('/create'),
            'edit' => Pages\EditUmrahGroup::route('/{record}/edit'),
        ];
    }
}
