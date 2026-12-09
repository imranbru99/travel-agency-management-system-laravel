<?php

namespace App\Modules\Leads\Enums;

enum LeadSource: string
{
    case FACEBOOK = 'facebook';
    case WALK_IN = 'walk_in';
    case WHATSAPP = 'whatsapp';
    case WEBSITE = 'website';
    case REFERRAL = 'referral';
    case PHONE_CALL = 'phone_call';
    case CORPORATE = 'corporate';

    public function label(): string
    {
        return match ($this) {
            self::FACEBOOK => 'Facebook',
            self::WALK_IN => 'Walk-in',
            self::WHATSAPP => 'WhatsApp',
            self::WEBSITE => 'Website Form',
            self::REFERRAL => 'Referral',
            self::PHONE_CALL => 'Phone Call',
            self::CORPORATE => 'Corporate',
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
