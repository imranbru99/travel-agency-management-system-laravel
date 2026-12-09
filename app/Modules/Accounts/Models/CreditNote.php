<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $issue_date
 * @property string|float $amount
 * @property string|float $exchange_rate
 */
class CreditNote extends Model
{
    use Auditable;

    protected $fillable = [
        'branch_id',
        'credit_note_number',
        'invoice_id',
        'customer_id',
        'issue_date',
        'amount',
        'currency',
        'exchange_rate',
        'reason',
        'status',
        'approved_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'amount' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CreditNote $note): void {
            if (blank($note->credit_note_number)) {
                $note->credit_note_number = 'CN-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
