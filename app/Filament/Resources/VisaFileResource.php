<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisaFileResource\Pages;
use App\Filament\Resources\VisaFileResource\RelationManagers;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaCountry;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Services\VisaService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class VisaFileResource extends Resource
{
    protected static ?string $model = VisaFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Visa Files';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'file_number';

    /**
     * @return Builder<VisaFile>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user !== null && ! $user->can('visa.view_any')) {
            $query->where(function (Builder $q) use ($user): void {
                $q->where('officer_id', $user->id)->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('VisaFileTabs')
                ->columnSpanFull()
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Application Details')
                        ->columns(3)
                        ->schema([
                            Forms\Components\TextInput::make('file_number')->disabled()->dehydrated(false)->placeholder('Auto-generated'),
                            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
                            Forms\Components\Select::make('visa_country_id')
                                ->label('Visa Package / Checklist Template')
                                ->options(fn (): array => VisaCountry::query()->with(['country', 'visaType'])->get()->mapWithKeys(fn (VisaCountry $vc): array => [$vc->id => $vc->displayTitle()])->all())
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (?int $state, Forms\Set $set): void {
                                    if ($state === null) {
                                        return;
                                    }
                                    $vc = VisaCountry::query()->find($state);
                                    if ($vc !== null) {
                                        $set('country_id', $vc->country_id);
                                        $set('visa_type_id', $vc->visa_type_id);
                                        $set('entry_type', $vc->entry_type);
                                        $set('duration_days', $vc->duration_days);
                                        $set('embassy_vfs', $vc->embassy_name);
                                        $set('embassy_fee', $vc->embassy_fee);
                                        $set('service_charge', $vc->service_charge);
                                        $set('courier_fee', $vc->courier_fee);
                                        $set('selling_price', $vc->selling_price);
                                    }
                                }),
                            Forms\Components\Select::make('country_id')->relationship('country', 'name')->searchable()->preload()->required(),
                            Forms\Components\Select::make('visa_type_id')->relationship('visaType', 'name')->searchable()->preload()->required(),
                            Forms\Components\Select::make('processing_type')->options(['normal' => 'Normal', 'urgent' => 'Urgent'])->default('normal')->required(),
                            Forms\Components\Select::make('entry_type')->options(['single' => 'Single', 'double' => 'Double', 'multiple' => 'Multiple'])->default('single'),
                            Forms\Components\TextInput::make('duration_days')->numeric()->default(30)->suffix('days'),
                            Forms\Components\TextInput::make('embassy_vfs')->label('Embassy / VFS / Consulate'),
                            Forms\Components\Select::make('officer_id')->relationship('officer', 'name')->searchable()->preload()->default(fn () => Auth::id()),
                            Forms\Components\Select::make('status')->options(VisaStatus::options())->default('inquiry')->required(),
                            Forms\Components\Toggle::make('notify_customer_on_change')->label('Notify Customer on Status Change')->default(true),
                        ]),
                    Forms\Components\Tabs\Tab::make('Fees & Profit')
                        ->columns(3)
                        ->schema([
                            Forms\Components\TextInput::make('embassy_fee')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('service_charge')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('courier_fee')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('other_fee')->numeric()->prefix('৳')->default(0),
                            Forms\Components\Select::make('supplier_id')->relationship('supplier', 'name')->searchable()->preload()->label('Outsourced Visa Agent'),
                            Forms\Components\TextInput::make('supplier_cost')->numeric()->prefix('৳')->default(0),
                            Forms\Components\TextInput::make('selling_price')->numeric()->prefix('৳')->default(0)->required(),
                            Forms\Components\TextInput::make('profit_amount')->numeric()->prefix('৳')->disabled()->dehydrated(false),
                            Forms\Components\TextInput::make('refund_on_rejection_rule')->label('Refund Rule on Rejection')->columnSpanFull(),
                        ]),
                    Forms\Components\Tabs\Tab::make('Appointments, Embassy & Result')
                        ->columns(3)
                        ->schema([
                            Forms\Components\DateTimePicker::make('appointment_date'),
                            Forms\Components\DateTimePicker::make('biometric_date'),
                            Forms\Components\DatePicker::make('submission_date'),
                            Forms\Components\DatePicker::make('expected_result_date'),
                            Forms\Components\TextInput::make('tracking_number')->label('Embassy / VFS Tracking #'),
                            Forms\Components\TextInput::make('visa_number'),
                            Forms\Components\DatePicker::make('visa_issue_date'),
                            Forms\Components\DatePicker::make('visa_expiry_date'),
                            Forms\Components\FileUpload::make('visa_copy_path')->disk('private_vault')->directory('visa-copies')->label('Visa Copy (Private Vault)'),
                            Forms\Components\Textarea::make('notes')->columnSpanFull(),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('file_number')->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('country.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visaType.name')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('completion_percent')->suffix('%')->label('Docs')->badge()->color(fn (int $state): string => $state === 100 ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (VisaStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('expected_result_date')
                    ->date()
                    ->color(fn (VisaFile $r): string => $r->isSlaBreached() ? 'danger' : 'gray')
                    ->label('SLA / Expected'),
                Tables\Columns\TextColumn::make('selling_price')->money('BDT')->toggleable(),
                Tables\Columns\TextColumn::make('profit_amount')->money('BDT')->color('success')->toggleable(),
                Tables\Columns\TextColumn::make('officer.name')->label('Officer')->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(VisaStatus::options()),
                Tables\Filters\SelectFilter::make('country_id')->relationship('country', 'name')->label('Country'),
                Tables\Filters\SelectFilter::make('officer_id')->relationship('officer', 'name')->label('Visa Officer'),
                Tables\Filters\Filter::make('sla_breached')
                    ->label('Pending Beyond SLA')
                    ->query(fn (Builder $q): Builder => $q->whereNotIn('status', ['approved', 'rejected', 'delivered', 'closed'])->whereNotNull('expected_result_date')->whereDate('expected_result_date', '<', now())),
            ])
            ->actions([
                Tables\Actions\Action::make('transition')
                    ->label('Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->form([
                        Forms\Components\Select::make('status')->options(VisaStatus::options())->default(fn (VisaFile $r): string => $r->status->value)->required(),
                        Forms\Components\Textarea::make('note')->label('Transition Note'),
                        Forms\Components\Toggle::make('notify_customer')->default(fn (VisaFile $r): bool => $r->notify_customer_on_change),
                    ])
                    ->action(function (VisaFile $record, array $data, VisaService $service): void {
                        $status = VisaStatus::from((string) $data['status']);
                        $service->transitionStatus($record, $status, $data['note'] ?? null, (bool) ($data['notify_customer'] ?? false));
                        Notification::make()->title("Status updated to {$status->label()}")->success()->send();
                    }),
                Tables\Actions\Action::make('invoice')
                    ->label('Invoice')
                    ->icon('heroicon-o-document-currency-bangladeshi')
                    ->color('success')
                    ->visible(fn (VisaFile $r): bool => $r->invoice_id === null && (float) $r->selling_price > 0)
                    ->requiresConfirmation()
                    ->action(function (VisaFile $record, VisaService $service): void {
                        $inv = $service->generateInvoice($record);
                        Notification::make()->title("Invoice {$inv->invoice_number} generated")->success()->send();
                    }),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('cover_sheet')
                        ->label('Print Cover Sheet')
                        ->icon('heroicon-o-printer')
                        ->url(fn (VisaFile $r): string => route('visa.pdf', [$r, 'cover-sheet']))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('doc_receipt')
                        ->label('Print Document Receipt')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->url(fn (VisaFile $r): string => route('visa.pdf', [$r, 'doc-receipt']))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('status_slip')
                        ->label('Print Status Slip (QR)')
                        ->icon('heroicon-o-qr-code')
                        ->url(fn (VisaFile $r): string => route('visa.pdf', [$r, 'status-slip']))
                        ->openUrlInNewTab(),
                    Tables\Actions\EditAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DocumentsRelationManager::class,
            RelationManagers\ApplicantsRelationManager::class,
            RelationManagers\StatusLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVisaFiles::route('/'),
            'create' => Pages\CreateVisaFile::route('/create'),
            'edit' => Pages\EditVisaFile::route('/{record}/edit'),
        ];
    }
}
