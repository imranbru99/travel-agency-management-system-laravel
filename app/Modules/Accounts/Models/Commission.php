<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $paid_at
 * @property string|float $base_amount
 * @property string|float $commission_rate
 * @property string|float $commission_amount
 */
class Commission extends Model
{
    use Auditable;

    protected $fillable = [
        'branch_id',
        'user_id',
        'invoice_id',
        'service_type',
        'period_month',
        'base_amount',
        'commission_rate',
        'commission_amount',
        'status',
        'approved_by',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'base_amount' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
