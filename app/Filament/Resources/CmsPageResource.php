<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CmsPageResource\Pages;
use App\Modules\Website\Models\CmsPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CmsPageResource extends Resource
{
    protected static ?string $model = CmsPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationGroup = 'Website CMS';

    protected static ?string $navigationLabel = 'Pages & Legal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(120),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('title_bn')->label('Title (Bangla)'),
            Forms\Components\RichEditor::make('body')->columnSpanFull(),
            Forms\Components\RichEditor::make('body_bn')->label('Body (Bangla)')->columnSpanFull(),
            Forms\Components\TextInput::make('seo_title'),
            Forms\Components\TextInput::make('seo_description'),
            Forms\Components\Toggle::make('is_published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('slug')->badge()->searchable(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->since(),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCmsPages::route('/')];
    }
}
