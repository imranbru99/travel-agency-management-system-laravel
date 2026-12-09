<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Modules\System\Services\TwoFactorService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class TwoFactorSecurity extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'My 2FA Security';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.two-factor-security';

    public ?string $pendingSecret = null;

    public ?string $qrSvg = null;

    public string $verificationCode = '';

    public function startSetup(TwoFactorService $twoFactor): void
    {
        /** @var User $user */
        $user = Auth::user();
        $this->pendingSecret = $twoFactor->generateSecret();
        $this->qrSvg = $twoFactor->qrCodeSvg($user, $this->pendingSecret);
    }

    public function confirmSetup(TwoFactorService $twoFactor): void
    {
        if (! filled($this->pendingSecret)) {
            return;
        }

        if (! $twoFactor->verify($this->pendingSecret, $this->verificationCode)) {
            Notification::make()->title(__('app.invalid_2fa_code'))->danger()->send();

            return;
        }

        /** @var User $user */
        $user = Auth::user();
        $user->forceFill([
            'two_factor_secret' => $this->pendingSecret,
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->put('two_factor_verified_at', now()->timestamp);
        $this->pendingSecret = null;
        $this->qrSvg = null;
        $this->verificationCode = '';

        Notification::make()->title('Two-Factor Authentication enabled.')->success()->send();
    }

    public function disableTwoFactor(): void
    {
        /** @var User $user */
        $user = Auth::user();
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        session()->forget('two_factor_verified_at');

        Notification::make()->title('Two-Factor Authentication disabled.')->warning()->send();
    }
}
