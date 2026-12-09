<?php

namespace App\Modules\Website\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CaptchaService
{
    public function verify(Request $request): bool
    {
        // Honeypot check: bots fill hidden website_url field
        if (filled($request->input('website_url'))) {
            return false;
        }

        $secret = (string) config('services.turnstile.secret_key', '');
        if (blank($secret) || app()->environment(['local', 'testing'])) {
            return true;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        if (blank($token)) {
            return false;
        }

        try {
            $resp = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);

            return (bool) $resp->json('success', false);
        } catch (\Throwable) {
            return false;
        }
    }
}
