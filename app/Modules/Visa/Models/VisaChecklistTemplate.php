<?php

namespace App\Modules\Visa\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisaChecklistTemplate extends Model
{
    protected $fillable = [
        'visa_country_id',
        'title',
        'title_bn',
        'description',
        'is_mandatory',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<VisaCountry, $this>
     */
    public function visaCountry(): BelongsTo
    {
        return $this->belongsTo(VisaCountry::class);
    }
}
