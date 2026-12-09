<?php

namespace App\Filament\Resources\VisaFileResource\RelationManagers;

use App\Modules\Visa\Models\VisaDocument;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Services\VisaService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    protected static ?string $title = 'Document Checklist';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\Select::make('status')
                ->options(['missing' => 'Missing', 'received' => 'Received', 'verified' => 'Verified', 'rejected' => 'Rejected'])
                ->default('missing')
                ->required(),
            Forms\Components\Toggle::make('is_mandatory')->default(true),
            Forms\Components\FileUpload::make('file_path')->disk('private_vault')->directory('visa-documents'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\IconColumn::make('is_mandatory')->boolean()->label('Required'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'verified' => 'success',
                    'received' => 'info',
                    'rejected' => 'danger',
                    default => 'warning',
                }),
                Tables\Columns\TextColumn::make('verifier.name')->label('Verified By')->placeholder('—'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->after(function (): void {
                    /** @var VisaFile $owner */
                    $owner = $this->getOwnerRecord();
                    app(VisaService::class)->recalculateCompletion($owner);
                }),
            ])
            ->actions([
                Tables\Actions\Action::make('verify')
                    ->label('Verify')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (VisaDocument $r): bool => $r->status !== 'verified')
                    ->action(function (VisaDocument $record): void {
                        $record->update([
                            'status' => 'verified',
                            'verified_by' => Auth::id(),
                            'verified_at' => now(),
                        ]);
                        /** @var VisaFile $owner */
                        $owner = $this->getOwnerRecord();
                        app(VisaService::class)->recalculateCompletion($owner);
                    }),
                Tables\Actions\EditAction::make()->after(function (): void {
                    /** @var VisaFile $owner */
                    $owner = $this->getOwnerRecord();
                    app(VisaService::class)->recalculateCompletion($owner);
                }),
                Tables\Actions\DeleteAction::make()->after(function (): void {
                    /** @var VisaFile $owner */
                    $owner = $this->getOwnerRecord();
                    app(VisaService::class)->recalculateCompletion($owner);
                }),
            ]);
    }
}
