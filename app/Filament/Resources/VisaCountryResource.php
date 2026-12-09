<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisaCountryResource\Pages;
use App\Filament\Resources\VisaCountryResource\RelationManagers;
use App\Modules\Visa\Models\VisaCountry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VisaCountryResource extends Resource
{
    protected static ?string $model = VisaCountry::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Visa Checklists & Pricing';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Country & Visa Configuration')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('country_id')->relationship('country', 'name')->searchable()->preload()->required(),
                    Forms\Components\Select::make('visa_type_id')->relationship('visaType', 'name')->searchable()->preload()->required(),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(120),
                    Forms\Components\Select::make('entry_type')->options(['single' => 'Single', 'double' => 'Double', 'multiple' => 'Multiple'])->default('single'),
                    Forms\Components\TextInput::make('duration_days')->numeric()->default(30)->suffix('days'),
                    Forms\Components\TextInput::make('validity_days')->numeric()->default(90)->suffix('days'),
                    Forms\Components\TextInput::make('processing_days_min')->numeric()->default(5),
                    Forms\Components\TextInput::make('processing_days_max')->numeric()->default(10),
                    Forms\Components\TextInput::make('sla_days')->numeric()->default(12)->label('SLA Days'),
                    Forms\Components\TextInput::make('embassy_name')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Fee Breakdown (BDT)')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('embassy_fee')->numeric()->default(0)->prefix('৳'),
                    Forms\Components\TextInput::make('service_charge')->numeric()->default(0)->prefix('৳'),
                    Forms\Components\TextInput::make('courier_fee')->numeric()->default(0)->prefix('৳'),
                    Forms\Components\TextInput::make('selling_price')->numeric()->default(0)->prefix('৳')->required(),
                ]),
            Forms\Components\Section::make('Website Content & SEO')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('overview')->rows(3),
                    Forms\Components\Textarea::make('overview_bn')->label('Overview (Bangla)')->rows(3),
                    Forms\Components\Textarea::make('refund_policy_on_rejection')->columnSpanFull(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('seo_title'),
                    Forms\Components\TextInput::make('seo_description'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('country.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visaType.name')->badge()->color('info'),
                Tables\Columns\TextColumn::make('selling_price')->money('BDT')->sortable(),
                Tables\Columns\TextColumn::make('sla_days')->suffix('d')->label('SLA'),
                Tables\Columns\TextColumn::make('checklist_templates_count')->counts('checklistTemplates')->label('Docs')->badge(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ChecklistTemplatesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVisaCountries::route('/'),
            'create' => Pages\CreateVisaCountry::route('/create'),
            'edit' => Pages\EditVisaCountry::route('/{record}/edit'),
        ];
    }
}
