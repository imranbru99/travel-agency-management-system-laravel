<?php

namespace App\Modules\Suppliers\Models;

use App\Modules\Accounts\Models\BankAccount;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $payment_date
 * @property string|float $exchange_rate
 * @property string|float $amount
 */
class SupplierPayment extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'payment_number',
        'supplier_id',
        'supplier_bill_id',
        'bank_account_id',
        'payment_date',
        'payment_method',
        'reference_no',
        'currency',
        'exchange_rate',
        'amount',
        'is_advance',
        'proof_path',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'amount' => 'decimal:2',
            'is_advance' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SupplierPayment $payment): void {
            if (blank($payment->payment_number)) {
                $payment->payment_number = 'SP-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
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
     * @return BelongsTo<SupplierBill, $this>
     */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(SupplierBill::class, 'supplier_bill_id');
    }

    /**
     * @return BelongsTo<BankAccount, $this>
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }
}
