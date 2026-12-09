<?php

namespace App\Modules\Visa\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisaType extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'name_bn',
        'description',
        'description_bn',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<VisaCountry, $this>
     */
    public function visaCountries(): HasMany
    {
        return $this->hasMany(VisaCountry::class);
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'bn' && filled($this->name_bn) ? (string) $this->name_bn : (string) $this->name;
    }
}
