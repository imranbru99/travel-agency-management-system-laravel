<?php

namespace App\Modules\Packages\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourItineraryDay extends Model
{
    protected $fillable = [
        'tour_package_id',
        'day_number',
        'title',
        'title_bn',
        'description',
        'description_bn',
        'meals',
        'hotel_name',
        'activities',
    ];

    /**
     * @return BelongsTo<TourPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }
}
