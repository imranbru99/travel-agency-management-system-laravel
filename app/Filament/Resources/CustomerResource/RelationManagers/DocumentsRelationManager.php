<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use App\Modules\Customers\Enums\DocumentType;
use App\Modules\Customers\Models\CustomerDocument;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    protected static ?string $title = 'Secure Document Vault';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('type')
                ->options(DocumentType::options())
                ->required(),
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\FileUpload::make('file_path')
                ->label('Document File (Private Vault)')
                ->disk('private_vault')
                ->directory('customer-documents')
                ->preserveFilenames()
                ->required(),
            Forms\Components\DatePicker::make('expiry_date'),
            Forms\Components\Toggle::make('is_verified')
                ->afterStateUpdated(function (Forms\Set $set, bool $state): void {
                    $set('verified_by', $state ? Auth::id() : null);
                }),
            Forms\Components\Hidden::make('verified_by'),
            Forms\Components\Hidden::make('disk')->default('private_vault'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('expiry_date')->date(),
                Tables\Columns\IconColumn::make('is_verified')->boolean(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Signed Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (CustomerDocument $record): string => $record->signedDownloadUrl())
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
