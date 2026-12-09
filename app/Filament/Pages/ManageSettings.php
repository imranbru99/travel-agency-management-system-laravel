<?php

namespace App\Filament\Pages;

use App\Modules\Settings\Services\SettingsService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

/**
 * @property Form $form
 */
class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'System Settings';

    protected static ?int $navigationSort = 15;

    protected static string $view = 'filament.pages.manage-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Auth::user()?->can('settings.view') ?? false;
    }

    public function mount(SettingsService $settings): void
    {
        $this->form->fill($settings->all());
    }

    public function form(Form $form): Form
    {
        $canEdit = Auth::user()?->can('settings.edit') ?? false;

        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Company Profile')
                            ->icon('heroicon-o-building-office')
                            ->columns(2)
                            ->schema([
                                Forms\Components\TextInput::make('company_name')->required()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_name_bn')->label('Company Name (Bangla)')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_tagline')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_tagline_bn')->label('Tagline (Bangla)')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_phone')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_whatsapp')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_email')->email()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_working_hours')->disabled(! $canEdit),
                                Forms\Components\Textarea::make('company_address')->columnSpanFull()->disabled(! $canEdit),
                                Forms\Components\Textarea::make('company_address_bn')->label('Address (Bangla)')->columnSpanFull()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('license_atab')->label('ATAB License')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('license_haab')->label('HAAB License')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('license_toab')->label('TOAB / Civil Aviation No.')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('company_tin_bin')->label('TIN / BIN')->disabled(! $canEdit),
                            ]),
                        Forms\Components\Tabs\Tab::make('Finance & Numbering')
                            ->icon('heroicon-o-banknotes')
                            ->columns(2)
                            ->schema([
                                Forms\Components\TextInput::make('base_currency')->default('BDT')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('default_tax_percent')->numeric()->suffix('%')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('exchange_rate_usd')->label('USD to BDT Rate')->numeric()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('exchange_rate_sar')->label('SAR to BDT Rate')->numeric()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('invoice_prefix')->default('INV')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('receipt_prefix')->default('MR')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('visa_prefix')->default('VS')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('umrah_prefix')->default('UM')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('hotel_prefix')->default('HB')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('tour_prefix')->default('TP')->disabled(! $canEdit),
                                Forms\Components\Textarea::make('invoice_footer_note')->columnSpanFull()->disabled(! $canEdit),
                            ]),
                        Forms\Components\Tabs\Tab::make('SMS, Email & Payment')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->columns(2)
                            ->schema([
                                Forms\Components\Select::make('sms_provider')
                                    ->options([
                                        'log' => 'Log Only (Dev/Testing)',
                                        'sslwireless' => 'SSL Wireless (BD)',
                                        'bulksmsbd' => 'BulkSMS BD',
                                        'mimsms' => 'MiM SMS (BD)',
                                    ])
                                    ->disabled(! $canEdit),
                                Forms\Components\TextInput::make('sms_api_key')->password()->revealable()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('sms_sender_id')->disabled(! $canEdit),
                                Forms\Components\Toggle::make('sms_enabled')->disabled(! $canEdit),
                                Forms\Components\Textarea::make('manual_payment_instructions')
                                    ->label('Manual Payment Instructions (bKash / Nagad / Bank)')
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->disabled(! $canEdit),
                                Forms\Components\Toggle::make('sslcommerz_enabled')->disabled(! $canEdit),
                                Forms\Components\TextInput::make('sslcommerz_store_id')->disabled(! $canEdit),
                            ]),
                        Forms\Components\Tabs\Tab::make('Features & Security')
                            ->icon('heroicon-o-shield-check')
                            ->columns(2)
                            ->schema([
                                Forms\Components\Toggle::make('enable_ticket_sales_entry')
                                    ->label('Enable Optional Ticket Sales Entry Module')
                                    ->disabled(! $canEdit),
                                Forms\Components\Toggle::make('enable_supplier_login')
                                    ->label('Allow Supplier Read-Only Login')
                                    ->disabled(! $canEdit),
                                Forms\Components\Toggle::make('enable_watermark_downloads')
                                    ->label('Watermark Vault Document Downloads')
                                    ->disabled(! $canEdit),
                                Forms\Components\Toggle::make('whatsapp_floating_enabled')
                                    ->label('Show Floating WhatsApp Button on Website')
                                    ->disabled(! $canEdit),
                                Forms\Components\TextInput::make('announcement_bar_en')
                                    ->label('Top Announcement Bar (EN)')
                                    ->columnSpanFull()
                                    ->disabled(! $canEdit),
                                Forms\Components\TextInput::make('announcement_bar_bn')
                                    ->label('Top Announcement Bar (BN)')
                                    ->columnSpanFull()
                                    ->disabled(! $canEdit),
                            ]),
                        Forms\Components\Tabs\Tab::make('SEO & Social')
                            ->icon('heroicon-o-globe-alt')
                            ->columns(2)
                            ->schema([
                                Forms\Components\TextInput::make('seo_default_title')->disabled(! $canEdit),
                                Forms\Components\Textarea::make('seo_default_description')->columnSpanFull()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('social_facebook')->url()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('social_instagram')->url()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('social_youtube')->url()->disabled(! $canEdit),
                                Forms\Components\TextInput::make('google_maps_embed')->columnSpanFull()->disabled(! $canEdit),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(SettingsService $settings): void
    {
        abort_unless(Auth::user()?->can('settings.edit') ?? false, 403);

        $state = $this->form->getState();
        $settings->setMany($state);

        Notification::make()
            ->title(__('app.settings_saved'))
            ->success()
            ->send();
    }
}
