<?php

namespace App\Modules\Umrah\Models;

use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $departure_date
 * @property Carbon $return_date
 * @property string|float $total_supplier_cost
 */
class UmrahGroup extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'umrah_package_id',
        'group_code',
        'name',
        'departure_date',
        'return_date',
        'guide_name',
        'guide_phone',
        'seat_count',
        'visa_batch_status',
        'flight_pnr_text',
        'makkah_hotel_confirmation',
        'madinah_hotel_confirmation',
        'supplier_id',
        'total_supplier_cost',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'total_supplier_cost' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (UmrahGroup $group): void {
            if (blank($group->group_code)) {
                $group->group_code = 'UMG-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<UmrahPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(UmrahPackage::class, 'umrah_package_id');
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return HasMany<UmrahRoom, $this>
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(UmrahRoom::class);
    }

    /**
     * @return HasMany<UmrahPassenger, $this>
     */
    public function passengers(): HasMany
    {
        return $this->hasMany(UmrahPassenger::class);
    }

    public function seatsRemaining(): int
    {
        $booked = $this->passengers()->where('status', '!=', 'cancelled')->count();

        return max(0, $this->seat_count - $booked);
    }
}
