<?php

namespace App\Modules\Hotels\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $issued_at
 */
class HotelVoucher extends Model
{
    protected $fillable = [
        'hotel_booking_id',
        'voucher_number',
        'issued_at',
        'issued_by',
        'terms',
        'share_token',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (HotelVoucher $voucher): void {
            if (blank($voucher->voucher_number)) {
                $voucher->voucher_number = 'HV-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
            if (blank($voucher->share_token)) {
                $voucher->share_token = Str::random(32);
            }
        });
    }

    /**
     * @return BelongsTo<HotelBooking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(HotelBooking::class, 'hotel_booking_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
