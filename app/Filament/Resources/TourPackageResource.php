<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourPackageResource\Pages;
use App\Filament\Resources\TourPackageResource\RelationManagers;
use App\Modules\Packages\Models\TourPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TourPackageResource extends Resource
{
    protected static ?string $model = TourPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Tour Packages';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Package Details')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(255)->columnSpan(2),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(150),
                    Forms\Components\TextInput::make('title_bn')->label('Title (Bangla)')->columnSpan(2),
                    Forms\Components\Select::make('category')
                        ->options([
                            'domestic' => 'Domestic (Bangladesh)',
                            'international' => 'International',
                            'honeymoon' => 'Honeymoon',
                            'corporate' => 'Corporate / MICE',
                            'group' => 'Group Tour',
                        ])
                        ->default('international')
                        ->required(),
                    Forms\Components\Select::make('country_id')->relationship('country', 'name')->searchable()->preload(),
                    Forms\Components\TextInput::make('destination_text')->required()->placeholder('Bangkok & Phuket, Thailand'),
                    Forms\Components\TextInput::make('duration_days')->numeric()->default(4)->required(),
                    Forms\Components\TextInput::make('duration_nights')->numeric()->default(3)->required(),
                    Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])->default('published'),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\Textarea::make('summary')->columnSpanFull(),
                    Forms\Components\Textarea::make('summary_bn')->label('Summary (Bangla)')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Pricing Tiers (BDT)')
                ->columns(5)
                ->schema([
                    Forms\Components\TextInput::make('price_per_person')->numeric()->prefix('৳')->required(),
                    Forms\Components\TextInput::make('price_couple')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('price_group_slab')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('price_child')->numeric()->prefix('৳')->default(0),
                    Forms\Components\TextInput::make('cost_per_person')->numeric()->prefix('৳')->default(0),
                ]),
            Forms\Components\Section::make('Inclusions, Media & SEO')
                ->columns(2)
                ->schema([
                    Forms\Components\TagsInput::make('inclusions'),
                    Forms\Components\TagsInput::make('exclusions'),
                    Forms\Components\TextInput::make('cover_image')->label('Cover Image Path'),
                    Forms\Components\TextInput::make('map_embed_url'),
                    Forms\Components\TextInput::make('seo_title'),
                    Forms\Components\TextInput::make('seo_description'),
                    Forms\Components\Textarea::make('terms')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(38),
                Tables\Columns\TextColumn::make('category')->badge()->color('info'),
                Tables\Columns\TextColumn::make('destination_text')->searchable(),
                Tables\Columns\TextColumn::make('duration_days')->formatStateUsing(fn (TourPackage $r): string => "{$r->duration_days}D/{$r->duration_nights}N"),
                Tables\Columns\TextColumn::make('price_per_person')->money('BDT')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => $s === 'published' ? 'success' : 'gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options(['domestic' => 'Domestic', 'international' => 'International', 'honeymoon' => 'Honeymoon', 'corporate' => 'Corporate', 'group' => 'Group']),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ItineraryDaysRelationManager::class,
            RelationManagers\DeparturesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourPackages::route('/'),
            'create' => Pages\CreateTourPackage::route('/create'),
            'edit' => Pages\EditTourPackage::route('/{record}/edit'),
        ];
    }
}
