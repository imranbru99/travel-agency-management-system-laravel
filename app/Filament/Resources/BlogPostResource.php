<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Modules\Website\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Website CMS';

    protected static ?string $navigationLabel = 'Blog / Travel Guide';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('blog_category_id')->relationship('category', 'name')->searchable()->preload(),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(160),
            Forms\Components\TextInput::make('title')->required()->columnSpanFull(),
            Forms\Components\TextInput::make('title_bn')->label('Title (Bangla)')->columnSpanFull(),
            Forms\Components\Textarea::make('excerpt')->columnSpanFull(),
            Forms\Components\Textarea::make('excerpt_bn')->label('Excerpt (Bangla)')->columnSpanFull(),
            Forms\Components\RichEditor::make('content')->required()->columnSpanFull(),
            Forms\Components\RichEditor::make('content_bn')->label('Content (Bangla)')->columnSpanFull(),
            Forms\Components\TextInput::make('cover_image'),
            Forms\Components\TagsInput::make('tags'),
            Forms\Components\TextInput::make('reading_minutes')->numeric()->default(5),
            Forms\Components\DateTimePicker::make('published_at')->default(now()),
            Forms\Components\Hidden::make('author_id')->default(fn () => Auth::id()),
            Forms\Components\Toggle::make('is_published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->limit(45),
                Tables\Columns\TextColumn::make('category.name')->badge(),
                Tables\Columns\TextColumn::make('published_at')->date()->sortable(),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
            ])
            ->defaultSort('published_at', 'desc')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBlogPosts::route('/')];
    }
}
