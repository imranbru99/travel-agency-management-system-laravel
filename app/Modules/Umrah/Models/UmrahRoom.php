<?php

namespace App\Modules\Umrah\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UmrahRoom extends Model
{
    protected $fillable = [
        'umrah_group_id',
        'city',
        'room_number',
        'sharing_type',
        'capacity',
        'gender_rule',
        'hotel_name',
        'notes',
    ];

    /**
     * @return BelongsTo<UmrahGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(UmrahGroup::class, 'umrah_group_id');
    }

    /**
     * @return HasMany<UmrahPassenger, $this>
     */
    public function makkahPassengers(): HasMany
    {
        return $this->hasMany(UmrahPassenger::class, 'makkah_room_id');
    }

    /**
     * @return HasMany<UmrahPassenger, $this>
     */
    public function madinahPassengers(): HasMany
    {
        return $this->hasMany(UmrahPassenger::class, 'madinah_room_id');
    }

    public function currentOccupantCount(): int
    {
        return $this->city === 'madinah'
            ? $this->madinahPassengers()->where('status', '!=', 'cancelled')->count()
            : $this->makkahPassengers()->where('status', '!=', 'cancelled')->count();
    }
}
