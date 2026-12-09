<?php

namespace App\Modules\System\Support;

final class SensitiveHash
{
    public static function make(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = strtoupper(preg_replace('/\s+/', '', trim($value)) ?? '');
        if ($normalized === '') {
            return null;
        }

        return hash_hmac('sha256', $normalized, (string) config('app.key'));
    }

    public static function lastDigits(?string $value, int $count = 4): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = preg_replace('/[^A-Za-z0-9]/', '', trim($value)) ?? '';
        if ($cleaned === '') {
            return null;
        }

        return strtoupper(substr($cleaned, -$count));
    }
}
