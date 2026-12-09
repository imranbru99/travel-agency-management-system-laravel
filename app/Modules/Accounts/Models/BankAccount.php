<?php

namespace App\Modules\Accounts\Models;

use App\Modules\Settings\Models\Branch;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string|float $opening_balance
 * @property string|float $current_balance
 */
class BankAccount extends Model
{
    use Auditable;

    protected $fillable = [
        'branch_id',
        'account_id',
        'name',
        'type',
        'bank_name',
        'account_number',
        'branch_name',
        'currency',
        'opening_balance',
        'current_balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'current_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
