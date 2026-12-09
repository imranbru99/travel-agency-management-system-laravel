<?php

namespace App\Modules\Packages\Models;

use App\Modules\Settings\Models\Country;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string|float $price_per_person
 * @property string|float $price_couple
 * @property string|float $price_group_slab
 * @property string|float $price_child
 * @property string|float $cost_per_person
 */
class TourPackage extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'title_bn',
        'country_id',
        'destination_text',
        'category',
        'duration_days',
        'duration_nights',
        'summary',
        'summary_bn',
        'description',
        'description_bn',
        'price_per_person',
        'price_couple',
        'price_group_slab',
        'price_child',
        'cost_per_person',
        'currency',
        'inclusions',
        'exclusions',
        'terms',
        'map_embed_url',
        'cover_image',
        'gallery',
        'rating_avg',
        'reviews_count',
        'status',
        'is_featured',
        'seo_title',
        'seo_description',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'price_per_person' => 'decimal:2',
            'price_couple' => 'decimal:2',
            'price_group_slab' => 'decimal:2',
            'price_child' => 'decimal:2',
            'cost_per_person' => 'decimal:2',
            'rating_avg' => 'decimal:2',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'gallery' => 'array',
            'is_featured' => 'boolean',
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
     * @return HasMany<TourItineraryDay, $this>
     */
    public function itineraryDays(): HasMany
    {
        return $this->hasMany(TourItineraryDay::class)->orderBy('day_number');
    }

    /**
     * @return HasMany<TourDeparture, $this>
     */
    public function departures(): HasMany
    {
        return $this->hasMany(TourDeparture::class)->orderBy('departure_date');
    }

    /**
     * @return HasMany<TourBooking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(TourBooking::class);
    }

    public function localizedTitle(): string
    {
        return app()->getLocale() === 'bn' && filled($this->title_bn) ? (string) $this->title_bn : (string) $this->title;
    }

    public function localizedSummary(): string
    {
        return app()->getLocale() === 'bn' && filled($this->summary_bn) ? (string) $this->summary_bn : (string) ($this->summary ?? '');
    }
}
