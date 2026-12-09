<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Modules\Website\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Website CMS';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('author_name')->required(),
            Forms\Components\TextInput::make('author_role')->placeholder('Dhaka · Umrah Pilgrim'),
            Forms\Components\Select::make('service_type')->options(['umrah' => 'Umrah', 'visa' => 'Visa', 'tour' => 'Tour', 'hotel' => 'Hotel'])->default('umrah'),
            Forms\Components\Select::make('rating')->options([5 => '5 Stars', 4 => '4 Stars', 3 => '3 Stars'])->default(5),
            Forms\Components\Textarea::make('quote')->required()->columnSpanFull(),
            Forms\Components\Textarea::make('quote_bn')->label('Quote (Bangla)')->columnSpanFull(),
            Forms\Components\Toggle::make('is_featured')->default(true),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('author_name')->searchable(),
                Tables\Columns\TextColumn::make('service_type')->badge(),
                Tables\Columns\TextColumn::make('rating')->formatStateUsing(fn (int $r): string => str_repeat('★', $r))->color('warning'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTestimonials::route('/')];
    }
}
