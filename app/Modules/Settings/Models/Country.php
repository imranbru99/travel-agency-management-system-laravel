<?php

namespace App\Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'code',
        'name',
        'name_bn',
        'region',
        'currency_code',
        'flag_emoji',
        'is_visa_destination',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_visa_destination' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<City, $this>
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function localizedName(): string
    {
        if (app()->getLocale() === 'bn' && filled($this->name_bn)) {
            return (string) $this->name_bn;
        }

        return (string) $this->name;
    }
}
