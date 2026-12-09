<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotificationTemplateResource\Pages;
use App\Modules\System\Models\NotificationTemplate;
use App\Modules\System\Services\CommunicationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class NotificationTemplateResource extends Resource
{
    protected static ?string $model = NotificationTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'SMS / Email / WA Templates';

    protected static ?int $navigationSort = 16;

    public static function canViewAny(): bool
    {
        return Auth::user()?->can('notifications_templates.view') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('key')->required()->unique(ignoreRecord: true)->maxLength(100),
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\Select::make('channel')->options(['sms' => 'SMS', 'email' => 'Email', 'whatsapp' => 'WhatsApp'])->required(),
            Forms\Components\TextInput::make('subject'),
            Forms\Components\Textarea::make('body_en')->label('Body (English)')->required()->columnSpanFull(),
            Forms\Components\Textarea::make('body_bn')->label('Body (Bangla)')->columnSpanFull(),
            Forms\Components\TagsInput::make('variables')->placeholder('{customer_name}')->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')->badge()->searchable(),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('channel')->badge()->color('info'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([
                Tables\Actions\Action::make('test_sms')
                    ->label('Test Send')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (NotificationTemplate $r): bool => $r->channel === 'sms')
                    ->form([
                        Forms\Components\TextInput::make('phone')->tel()->required()->default('+8801711000100'),
                    ])
                    ->action(function (NotificationTemplate $record, array $data, CommunicationService $comms): void {
                        $log = $comms->sendSmsFromTemplate((string) $data['phone'], $record->key, [
                            'customer_name' => 'Demo Client',
                            'due_amount' => '৳15,000.00',
                            'file_number' => 'VS-202612-0001',
                            'status' => 'Approved',
                        ]);
                        Notification::make()->title("Test SMS {$log->status} via {$log->provider}")->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageNotificationTemplates::route('/'),
        ];
    }
}
