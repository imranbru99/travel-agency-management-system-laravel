<?php

namespace App\Modules\Packages\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $departure_date
 * @property Carbon|null $return_date
 * @property string|float|null $override_price
 */
class TourDeparture extends Model
{
    protected $fillable = [
        'tour_package_id',
        'departure_date',
        'return_date',
        'total_seats',
        'booked_seats',
        'override_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'override_price' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<TourPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    public function seatsLeft(): int
    {
        return max(0, $this->total_seats - $this->booked_seats);
    }
}
