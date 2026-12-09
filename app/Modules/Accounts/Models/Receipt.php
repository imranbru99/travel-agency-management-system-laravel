<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property PaymentMethod $payment_method
 * @property Carbon $receipt_date
 * @property string|float $exchange_rate
 * @property string|float $amount
 * @property string|float $unallocated_amount
 */
class Receipt extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'receipt_number',
        'customer_id',
        'bank_account_id',
        'receipt_date',
        'payment_method',
        'reference_no',
        'currency',
        'exchange_rate',
        'amount',
        'unallocated_amount',
        'is_refund',
        'proof_path',
        'status',
        'notes',
        'received_by',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethod::class,
            'receipt_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'amount' => 'decimal:2',
            'unallocated_amount' => 'decimal:2',
            'is_refund' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Receipt $receipt): void {
            if (blank($receipt->receipt_number)) {
                $prefix = (string) app(SettingsService::class)->get('receipt_prefix', 'MR');
                $receipt->receipt_number = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<BankAccount, $this>
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * @return HasMany<ReceiptAllocation, $this>
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(ReceiptAllocation::class);
    }
}
