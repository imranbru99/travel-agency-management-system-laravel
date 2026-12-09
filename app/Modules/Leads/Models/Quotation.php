<?php

namespace App\Modules\Leads\Models;

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Leads\Enums\QuotationStatus;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property QuotationStatus $status
 * @property Carbon $quote_date
 * @property Carbon|null $valid_until
 */
class Quotation extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'quote_number',
        'customer_id',
        'lead_id',
        'title',
        'quote_date',
        'valid_until',
        'currency',
        'exchange_rate',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'status',
        'terms',
        'notes',
        'share_token',
        'assigned_to',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => QuotationStatus::class,
            'quote_date' => 'date',
            'valid_until' => 'date',
            'exchange_rate' => 'decimal:6',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Quotation $quotation): void {
            if (blank($quotation->quote_number)) {
                $quotation->quote_number = 'QT-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
            if (blank($quotation->share_token)) {
                $quotation->share_token = Str::random(32);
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
     * @return BelongsTo<Lead, $this>
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return HasMany<QuotationItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }
}
