<?php

namespace App\Modules\Hotels\Models;

use App\Modules\Settings\Models\City;
use App\Modules\Settings\Models\Country;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hotel extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'name_bn',
        'country_id',
        'city_id',
        'city_name',
        'star_rating',
        'address',
        'phone',
        'email',
        'contact_person',
        'default_supplier_id',
        'amenities',
        'contract_rates',
        'cover_image',
        'is_featured',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'contract_rates' => 'array',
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
     * @return BelongsTo<City, $this>
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function defaultSupplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'default_supplier_id');
    }

    /**
     * @return HasMany<HotelBooking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(HotelBooking::class);
    }
}
