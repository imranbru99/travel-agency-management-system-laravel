<?php

namespace App\Modules\Visa\Models;

use App\Modules\Settings\Models\Country;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string|float $embassy_fee
 * @property string|float $service_charge
 * @property string|float $courier_fee
 * @property string|float $selling_price
 */
class VisaCountry extends Model
{
    protected $fillable = [
        'country_id',
        'visa_type_id',
        'slug',
        'entry_type',
        'duration_days',
        'validity_days',
        'processing_days_min',
        'processing_days_max',
        'sla_days',
        'embassy_name',
        'embassy_fee',
        'service_charge',
        'courier_fee',
        'selling_price',
        'currency',
        'overview',
        'overview_bn',
        'process_steps',
        'faqs',
        'refund_policy_on_rejection',
        'is_featured',
        'is_active',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'embassy_fee' => 'decimal:2',
            'service_charge' => 'decimal:2',
            'courier_fee' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'process_steps' => 'array',
            'faqs' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Country, $this>
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * @return BelongsTo<VisaType, $this>
     */
    public function visaType(): BelongsTo
    {
        return $this->belongsTo(VisaType::class);
    }

    /**
     * @return HasMany<VisaChecklistTemplate, $this>
     */
    public function checklistTemplates(): HasMany
    {
        return $this->hasMany(VisaChecklistTemplate::class)->orderBy('sort_order');
    }

    public function displayTitle(): string
    {
        $countryName = $this->country !== null ? $this->country->localizedName() : '';
        $typeName = $this->visaType !== null ? $this->visaType->localizedName() : '';

        return trim("{$countryName} — {$typeName}");
    }
}
