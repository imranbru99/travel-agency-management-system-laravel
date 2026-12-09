<?php

namespace App\Modules\System\Support;

final class Money
{
    public static function normalize(string|int|float|null $amount, int $scale = 2): string
    {
        if ($amount === null || $amount === '') {
            return number_format(0, $scale, '.', '');
        }

        if (is_string($amount)) {
            $clean = trim(str_replace(',', '', $amount));
            if ($clean === '' || ! is_numeric($clean)) {
                return number_format(0, $scale, '.', '');
            }

            return bcadd($clean, '0', $scale);
        }

        return number_format((float) $amount, $scale, '.', '');
    }

    public static function add(string|int|float|null $a, string|int|float|null $b, int $scale = 2): string
    {
        return bcadd(self::normalize($a, $scale), self::normalize($b, $scale), $scale);
    }

    public static function sub(string|int|float|null $a, string|int|float|null $b, int $scale = 2): string
    {
        return bcsub(self::normalize($a, $scale), self::normalize($b, $scale), $scale);
    }

    public static function mul(string|int|float|null $a, string|int|float|null $b, int $scale = 2): string
    {
        return bcmul(self::normalize($a, 6), self::normalize($b, 6), $scale);
    }

    public static function div(string|int|float|null $a, string|int|float|null $b, int $scale = 2): string
    {
        $divisor = self::normalize($b, 6);
        if (bccomp($divisor, '0', 6) === 0) {
            return number_format(0, $scale, '.', '');
        }

        return bcdiv(self::normalize($a, 6), $divisor, $scale);
    }

    public static function compare(string|int|float|null $a, string|int|float|null $b, int $scale = 2): int
    {
        return bccomp(self::normalize($a, $scale), self::normalize($b, $scale), $scale);
    }

    public static function toBase(string|int|float|null $amount, string|int|float|null $exchangeRate = '1'): string
    {
        return self::mul($amount, $exchangeRate, 2);
    }

    public static function symbol(string $currency = 'BDT'): string
    {
        return match (strtoupper($currency)) {
            'BDT' => '৳',
            'USD' => '$',
            'SAR' => 'SAR ',
            'EUR' => '€',
            'GBP' => '£',
            default => strtoupper($currency).' ',
        };
    }

    public static function format(string|int|float|null $amount, string $currency = 'BDT'): string
    {
        $value = (float) self::normalize($amount, 2);

        return self::symbol($currency).number_format($value, 2);
    }
}
