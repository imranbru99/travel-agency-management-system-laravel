<?php

namespace App\Modules\Suppliers\Models;

use App\Modules\System\Support\Money;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $bill_date
 * @property Carbon|null $due_date
 * @property string|float $exchange_rate
 * @property string|float $amount
 * @property string|float $paid_amount
 * @property string|float $due_amount
 */
class SupplierBill extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'bill_number',
        'supplier_id',
        'reference_no',
        'service_type',
        'billable_type',
        'billable_id',
        'bill_date',
        'due_date',
        'currency',
        'exchange_rate',
        'amount',
        'paid_amount',
        'due_amount',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'bill_date' => 'date',
            'due_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SupplierBill $bill): void {
            if (blank($bill->bill_number)) {
                $bill->bill_number = 'SB-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
            if (Money::compare($bill->due_amount, '0') === 0) {
                $bill->due_amount = Money::sub($bill->amount, $bill->paid_amount);
            }
        });
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function billable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return HasMany<SupplierPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }
}
