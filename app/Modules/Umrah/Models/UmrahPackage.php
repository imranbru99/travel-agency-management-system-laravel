<?php

namespace App\Modules\Umrah\Models;

use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $cutoff_date
 * @property string|float $price_quad
 * @property string|float $price_triple
 * @property string|float $price_double
 * @property string|float $price_single
 * @property string|float $price_child
 * @property string|float $price_infant
 * @property string|float $sar_cost_reference
 * @property string|float $cost_per_pax
 */
class UmrahPackage extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'name_bn',
        'season',
        'duration_days',
        'makkah_nights',
        'madinah_nights',
        'makkah_hotel',
        'makkah_hotel_distance',
        'makkah_hotel_stars',
        'madinah_hotel',
        'madinah_hotel_distance',
        'madinah_hotel_stars',
        'flight_info',
        'transport_info',
        'ziyarat_info',
        'meal_plan',
        'inclusions',
        'exclusions',
        'itinerary',
        'faqs',
        'price_quad',
        'price_triple',
        'price_double',
        'price_single',
        'price_child',
        'price_infant',
        'sar_cost_reference',
        'cost_per_pax',
        'seat_quota',
        'cutoff_date',
        'cover_image',
        'gallery',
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
            'inclusions' => 'array',
            'exclusions' => 'array',
            'itinerary' => 'array',
            'faqs' => 'array',
            'gallery' => 'array',
            'price_quad' => 'decimal:2',
            'price_triple' => 'decimal:2',
            'price_double' => 'decimal:2',
            'price_single' => 'decimal:2',
            'price_child' => 'decimal:2',
            'price_infant' => 'decimal:2',
            'sar_cost_reference' => 'decimal:2',
            'cost_per_pax' => 'decimal:2',
            'cutoff_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return HasMany<UmrahGroup, $this>
     */
    public function groups(): HasMany
    {
        return $this->hasMany(UmrahGroup::class);
    }

    public function localizedName(): string
    {
        return app()->getLocale() === 'bn' && filled($this->name_bn) ? (string) $this->name_bn : (string) $this->name;
    }

    public function priceForSharing(string $sharingType): string
    {
        return (string) match ($sharingType) {
            'triple' => $this->price_triple,
            'double' => $this->price_double,
            'single' => $this->price_single,
            'child' => $this->price_child,
            'infant' => $this->price_infant,
            default => $this->price_quad,
        };
    }
}
