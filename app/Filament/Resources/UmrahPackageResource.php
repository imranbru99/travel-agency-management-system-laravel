<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmrahPackageResource\Pages;
use App\Modules\Umrah\Models\UmrahPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UmrahPackageResource extends Resource
{
    protected static ?string $model = UmrahPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-moon';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Umrah Packages';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('UmrahPackageTabs')
                ->columnSpanFull()
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Package & Hotels')
                        ->columns(3)
                        ->schema([
                            Forms\Components\TextInput::make('name')->required()->maxLength(255)->columnSpan(2),
                            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(150),
                            Forms\Components\TextInput::make('name_bn')->label('Name (Bangla)')->columnSpan(2),
                            Forms\Components\TextInput::make('season')->placeholder('Ramadan 2027 / Winter 2026'),
                            Forms\Components\TextInput::make('duration_days')->numeric()->default(14)->suffix('days'),
                            Forms\Components\TextInput::make('makkah_nights')->numeric()->default(7),
                            Forms\Components\TextInput::make('madinah_nights')->numeric()->default(6),
                            Forms\Components\TextInput::make('makkah_hotel')->label('Makkah Hotel'),
                            Forms\Components\TextInput::make('makkah_hotel_distance')->placeholder('150m from Haram'),
                            Forms\Components\TextInput::make('makkah_hotel_stars')->numeric()->default(5),
                            Forms\Components\TextInput::make('madinah_hotel')->label('Madinah Hotel'),
                            Forms\Components\TextInput::make('madinah_hotel_distance')->placeholder('100m from Masjid Nabawi'),
                            Forms\Components\TextInput::make('madinah_hotel_stars')->numeric()->default(5),
                            Forms\Components\TextInput::make('meal_plan')->placeholder('Daily Buffet Breakfast & Dinner'),
                            Forms\Components\TextInput::make('seat_quota')->numeric()->default(40),
                            Forms\Components\DatePicker::make('cutoff_date'),
                            Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'sold_out' => 'Sold Out', 'archived' => 'Archived'])->default('published'),
                            Forms\Components\Toggle::make('is_featured')->default(false),
                        ]),
                    Forms\Components\Tabs\Tab::make('Pricing (BDT & SAR Ref)')
                        ->columns(4)
                        ->schema([
                            Forms\Components\TextInput::make('price_quad')->numeric()->prefix('৳')->required(),
                            Forms\Components\TextInput::make('price_triple')->numeric()->prefix('৳')->required(),
                            Forms\Components\TextInput::make('price_double')->numeric()->prefix('৳')->required(),
                            Forms\Components\TextInput::make('price_single')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('price_child')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('price_infant')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('sar_cost_reference')->numeric()->prefix('SAR')->default(0),
                            Forms\Components\TextInput::make('cost_per_pax')->numeric()->prefix('৳')->label('Estimated Cost / Pax')->default(0),
                        ]),
                    Forms\Components\Tabs\Tab::make('Flights, Ziyarat & Media')
                        ->columns(2)
                        ->schema([
                            Forms\Components\Textarea::make('flight_info')->label('Flight Details (Manual Text — External Tickets)'),
                            Forms\Components\Textarea::make('transport_info'),
                            Forms\Components\Textarea::make('ziyarat_info')->columnSpanFull(),
                            Forms\Components\TagsInput::make('inclusions')->columnSpanFull(),
                            Forms\Components\TagsInput::make('exclusions')->columnSpanFull(),
                            Forms\Components\TextInput::make('cover_image')->label('Cover Image Path')->columnSpanFull(),
                            Forms\Components\TextInput::make('seo_title'),
                            Forms\Components\TextInput::make('seo_description'),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('season')->badge()->color('info'),
                Tables\Columns\TextColumn::make('duration_days')->suffix('d'),
                Tables\Columns\TextColumn::make('price_quad')->money('BDT')->label('Quad'),
                Tables\Columns\TextColumn::make('price_double')->money('BDT')->label('Double'),
                Tables\Columns\TextColumn::make('groups_count')->counts('groups')->label('Groups')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => $s === 'published' ? 'success' : 'gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('brochure')
                    ->label('Brochure PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (UmrahPackage $r): string => route('umrah.brochure', $r))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUmrahPackages::route('/'),
            'create' => Pages\CreateUmrahPackage::route('/create'),
            'edit' => Pages\EditUmrahPackage::route('/{record}/edit'),
        ];
    }
}
