<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Modules\Website\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Website CMS';

    protected static ?string $navigationLabel = 'Hero Slides & Banners';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('position')->options(['hero' => 'Hero Slider', 'promo' => 'Offers / Promo', 'popup' => 'Popup Offer'])->default('hero')->required(),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('title_bn')->label('Title (Bangla)'),
            Forms\Components\Textarea::make('subtitle'),
            Forms\Components\Textarea::make('subtitle_bn')->label('Subtitle (Bangla)'),
            Forms\Components\TextInput::make('cta_text')->default('Explore Packages'),
            Forms\Components\TextInput::make('cta_url')->default('/umrah'),
            Forms\Components\TextInput::make('image_path'),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position')->badge(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBanners::route('/')];
    }
}
