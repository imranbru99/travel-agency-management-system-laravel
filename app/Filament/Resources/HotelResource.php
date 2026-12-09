<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotelResource\Pages;
use App\Modules\Hotels\Models\Hotel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HotelResource extends Resource
{
    protected static ?string $model = Hotel::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Hotels Master';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(150),
            Forms\Components\Select::make('country_id')->relationship('country', 'name')->searchable()->preload()->required(),
            Forms\Components\TextInput::make('city_name')->required()->maxLength(120),
            Forms\Components\Select::make('star_rating')->options([3 => '3 Star', 4 => '4 Star', 5 => '5 Star'])->default(5)->required(),
            Forms\Components\Select::make('default_supplier_id')->relationship('defaultSupplier', 'name')->searchable()->preload()->label('Default Supplier'),
            Forms\Components\TextInput::make('phone'),
            Forms\Components\TextInput::make('email')->email(),
            Forms\Components\Textarea::make('address')->columnSpanFull(),
            Forms\Components\Repeater::make('contract_rates')
                ->label('Seasonal Contract Room Rates (Optional)')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('season')->placeholder('Winter / Peak'),
                    Forms\Components\TextInput::make('room_type')->placeholder('Deluxe Double'),
                    Forms\Components\TextInput::make('buying_rate')->numeric()->prefix('৳'),
                    Forms\Components\TextInput::make('selling_rate')->numeric()->prefix('৳'),
                ])
                ->columnSpanFull(),
            Forms\Components\Toggle::make('is_featured'),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->searchable(),
                Tables\Columns\TextColumn::make('country.name')->sortable(),
                Tables\Columns\TextColumn::make('star_rating')->formatStateUsing(fn (int $s): string => str_repeat('★', $s))->color('warning'),
                Tables\Columns\TextColumn::make('defaultSupplier.name')->label('Supplier')->toggleable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHotels::route('/'),
        ];
    }
}
