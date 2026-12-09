<?php

namespace App\Modules\Leads\Enums;

enum LeadStatus: string
{
    case NEW = 'new';
    case CONTACTED = 'contacted';
    case QUOTED = 'quoted';
    case FOLLOW_UP = 'follow_up';
    case WON = 'won';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'New',
            self::CONTACTED => 'Contacted',
            self::QUOTED => 'Quoted',
            self::FOLLOW_UP => 'Follow-up',
            self::WON => 'Won',
            self::LOST => 'Lost',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NEW => 'info',
            self::CONTACTED => 'primary',
            self::QUOTED => 'warning',
            self::FOLLOW_UP => 'secondary',
            self::WON => 'success',
            self::LOST => 'danger',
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
