<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $closing_date
 * @property string|float $opening_balance
 * @property string|float $total_in
 * @property string|float $total_out
 * @property string|float $expected_closing
 * @property string|float $actual_closing
 * @property string|float $mismatch_amount
 */
class CashClosing extends Model
{
    use Auditable;

    protected $fillable = [
        'branch_id',
        'bank_account_id',
        'closing_date',
        'opening_balance',
        'total_in',
        'total_out',
        'expected_closing',
        'actual_closing',
        'mismatch_amount',
        'mismatch_note',
        'is_locked',
        'closed_by',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'opening_balance' => 'decimal:2',
            'total_in' => 'decimal:2',
            'total_out' => 'decimal:2',
            'expected_closing' => 'decimal:2',
            'actual_closing' => 'decimal:2',
            'mismatch_amount' => 'decimal:2',
            'is_locked' => 'boolean',
        ];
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
    public function closer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
