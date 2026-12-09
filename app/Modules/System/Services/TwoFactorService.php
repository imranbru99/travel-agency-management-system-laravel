<?php

namespace App\Modules\System\Services;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorService
{
    public function __construct(
        private readonly Google2FA $google2fa,
        private readonly QrCodeService $qrCode,
    ) {}

    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    public function qrCodeSvg(User $user, string $secret): string
    {
        $company = (string) config('app.name', 'Safar Al-Barakah');
        $url = $this->google2fa->getQRCodeUrl($company, $user->email, $secret);

        return $this->qrCode->svg($url, 200);
    }

    public function verify(string $secret, string $code): bool
    {
        $normalized = preg_replace('/\s+/', '', trim($code)) ?? '';
        if ($normalized === '') {
            return false;
        }

        return (bool) $this->google2fa->verifyKey($secret, $normalized);
    }
}
