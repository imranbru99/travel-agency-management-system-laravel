<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Modules\Website\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Website CMS';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('category')->options(['umrah' => 'Umrah', 'visa' => 'Visa', 'tours' => 'Tours', 'hotels' => 'Hotels', 'payments' => 'Payments', 'general' => 'General'])->default('general')->required(),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            Forms\Components\TextInput::make('question')->required()->columnSpanFull(),
            Forms\Components\TextInput::make('question_bn')->label('Question (Bangla)')->columnSpanFull(),
            Forms\Components\Textarea::make('answer')->required()->columnSpanFull(),
            Forms\Components\Textarea::make('answer_bn')->label('Answer (Bangla)')->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category')->badge(),
                Tables\Columns\TextColumn::make('question')->searchable()->limit(55),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageFaqs::route('/')];
    }
}
