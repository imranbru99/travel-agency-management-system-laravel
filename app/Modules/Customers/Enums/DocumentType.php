<?php

namespace App\Modules\Customers\Enums;

enum DocumentType: string
{
    case PASSPORT = 'passport';
    case NID = 'nid';
    case PHOTO = 'photo';
    case BANK_STATEMENT = 'bank_statement';
    case BIRTH_CERTIFICATE = 'birth_certificate';
    case MARRIAGE_CERTIFICATE = 'marriage_certificate';
    case TRADE_LICENSE = 'trade_license';
    case NOC = 'noc';
    case VACCINE_CARD = 'vaccine_card';
    case VISA_COPY = 'visa_copy';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::PASSPORT => 'Passport Copy',
            self::NID => 'National ID (NID)',
            self::PHOTO => 'Passport Photo',
            self::BANK_STATEMENT => 'Bank Statement',
            self::BIRTH_CERTIFICATE => 'Birth Certificate',
            self::MARRIAGE_CERTIFICATE => 'Marriage Certificate / Nikahnama',
            self::TRADE_LICENSE => 'Trade License',
            self::NOC => 'NOC / Employment Letter',
            self::VACCINE_CARD => 'Vaccination Certificate',
            self::VISA_COPY => 'Visa Copy',
            self::OTHER => 'Other Document',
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
