<?php

namespace App\Modules\Accounts\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case BANK = 'bank';
    case BKASH = 'bkash';
    case NAGAD = 'nagad';
    case CARD = 'card';
    case CHEQUE = 'cheque';
    case ADJUSTMENT = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::CASH => 'Cash',
            self::BANK => 'Bank Transfer',
            self::BKASH => 'bKash',
            self::NAGAD => 'Nagad',
            self::CARD => 'Card (POS)',
            self::CHEQUE => 'Cheque',
            self::ADJUSTMENT => 'Adjustment',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}
