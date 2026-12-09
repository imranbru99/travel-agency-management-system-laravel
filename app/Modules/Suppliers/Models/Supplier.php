<?php

namespace App\Modules\Suppliers\Models;

use App\Models\User;
use App\Modules\Settings\Models\Branch;
use App\Modules\System\Support\Money;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property string|float $opening_balance
 * @property string|float $credit_limit
 */
class Supplier extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'user_id',
        'supplier_code',
        'name',
        'type',
        'contact_person',
        'phone',
        'whatsapp',
        'email',
        'address',
        'country',
        'currency',
        'opening_balance',
        'credit_limit',
        'is_active',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'credit_limit' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Supplier $supplier): void {
            if (blank($supplier->supplier_code)) {
                $supplier->supplier_code = 'SUP-'.strtoupper(Str::random(5));
            }
        });
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<SupplierBill, $this>
     */
    public function bills(): HasMany
    {
        return $this->hasMany(SupplierBill::class);
    }

    /**
     * @return HasMany<SupplierPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function payableBalance(): string
    {
        $billed = (string) $this->bills()->where('status', '!=', 'void')->sum('amount');
        $paid = (string) $this->payments()->sum('amount');

        return Money::sub(Money::add($this->opening_balance, $billed), $paid);
    }
}
