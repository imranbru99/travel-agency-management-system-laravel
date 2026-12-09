<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Customers\Models\Customer;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property InvoiceStatus $status
 * @property Carbon $invoice_date
 * @property Carbon|null $due_date
 * @property string|float $exchange_rate
 * @property string|float $subtotal
 * @property string|float $discount_amount
 * @property string|float $tax_amount
 * @property string|float $total_amount
 * @property string|float $paid_amount
 * @property string|float $due_amount
 * @property string|float $total_cost
 * @property string|float $profit_amount
 */
class Invoice extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'invoice_number',
        'customer_id',
        'quotation_id',
        'service_type',
        'billable_type',
        'billable_id',
        'invoice_date',
        'due_date',
        'currency',
        'exchange_rate',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'total_cost',
        'profit_amount',
        'status',
        'share_token',
        'notes',
        'terms',
        'assigned_to',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'invoice_date' => 'date',
            'due_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_amount' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'profit_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice): void {
            if (blank($invoice->invoice_number)) {
                $prefix = (string) app(SettingsService::class)->get('invoice_prefix', 'INV');
                $invoice->invoice_number = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
            if (blank($invoice->share_token)) {
                $invoice->share_token = Str::random(32);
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
     * @return BelongsTo<Quotation, $this>
     */
    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function billable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return HasMany<InvoiceItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<ReceiptAllocation, $this>
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(ReceiptAllocation::class);
    }

    /**
     * @return HasMany<CreditNote, $this>
     */
    public function creditNotes(): HasMany
    {
        return $this->hasMany(CreditNote::class);
    }
}
