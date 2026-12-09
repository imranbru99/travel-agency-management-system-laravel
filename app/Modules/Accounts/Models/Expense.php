<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $expense_date
 * @property string|float $exchange_rate
 * @property string|float $amount
 */
class Expense extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'voucher_number',
        'expense_category_id',
        'bank_account_id',
        'expense_date',
        'title',
        'currency',
        'exchange_rate',
        'amount',
        'payment_method',
        'reference_no',
        'attachment_path',
        'is_recurring',
        'recurrence_interval',
        'status',
        'approved_by',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'amount' => 'decimal:2',
            'is_recurring' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Expense $expense): void {
            if (blank($expense->voucher_number)) {
                $expense->voucher_number = 'EXP-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<ExpenseCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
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
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
