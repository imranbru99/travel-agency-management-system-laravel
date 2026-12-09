<?php

namespace App\Modules\Umrah\Models;

use App\Modules\Accounts\Models\Receipt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $due_date
 * @property Carbon|null $paid_at
 * @property string|float $amount
 * @property string|float $paid_amount
 */
class UmrahInstallment extends Model
{
    protected $fillable = [
        'umrah_passenger_id',
        'installment_no',
        'title',
        'due_date',
        'amount',
        'paid_amount',
        'status',
        'paid_at',
        'receipt_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<UmrahPassenger, $this>
     */
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(UmrahPassenger::class, 'umrah_passenger_id');
    }

    /**
     * @return BelongsTo<Receipt, $this>
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }
}
