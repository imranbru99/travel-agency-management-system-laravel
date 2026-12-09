<?php

namespace App\Modules\Settings\Services;

use App\Modules\Settings\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    private const CACHE_KEY = 'tams.settings.all';

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        try {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Cache::remember(self::CACHE_KEY, now()->addHours(12), function (): array {
                $settings = [];
                foreach (Setting::query()->get() as $setting) {
                    $settings[$setting->key] = $this->castValue($setting->value, $setting->type);
                }

                return $settings;
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public function set(
        string $key,
        mixed $value,
        string $group = 'general',
        string $type = 'string',
        bool $isPublic = false
    ): void {
        $serialized = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json', 'array' => json_encode($value, JSON_UNESCAPED_UNICODE),
            default => $value === null ? null : (string) $value,
        };

        Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $serialized,
                'type' => $type,
                'is_public' => $isPublic,
            ]
        );

        $this->flush();
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            $type = match (true) {
                is_bool($value) => 'boolean',
                is_array($value) => 'json',
                is_int($value) => 'integer',
                is_float($value) => 'decimal',
                default => 'string',
            };

            $existing = Setting::query()->where('key', $key)->first();
            $this->set(
                $key,
                $value,
                $existing ? $existing->group : $group,
                $existing ? $existing->type : $type,
                $existing ? $existing->is_public : false,
            );
        }
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function companyName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        if ($locale === 'bn') {
            return (string) $this->get('company_name_bn', 'সফর আল-বারাকাহ ট্রাভেলস অ্যান্ড ট্যুরস');
        }

        return (string) $this->get('company_name', 'Safar Al-Barakah Travels & Tours');
    }

    public function ticketSalesEnabled(): bool
    {
        return (bool) $this->get('enable_ticket_sales_entry', true);
    }

    public function supplierLoginEnabled(): bool
    {
        return (bool) $this->get('enable_supplier_login', true);
    }

    public function exchangeRate(string $currency): string
    {
        return match (strtoupper($currency)) {
            'BDT' => '1.000000',
            'USD' => (string) $this->get('exchange_rate_usd', '122.000000'),
            'SAR' => (string) $this->get('exchange_rate_sar', '32.500000'),
            'EUR' => (string) $this->get('exchange_rate_eur', '132.000000'),
            default => '1.000000',
        };
    }

    private function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean' => in_array(strtolower($value), ['1', 'true', 'yes'], true),
            'integer' => (int) $value,
            'decimal', 'float' => (float) $value,
            'json', 'array' => json_decode($value, true) ?? [],
            default => $value,
        };
    }
}
