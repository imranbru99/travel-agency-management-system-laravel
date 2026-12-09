<?php

namespace App\Modules\Tickets\Models;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Models\Airline;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\System\Support\Money;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $travel_date
 * @property string|float $exchange_rate
 * @property string|float $cost_price
 * @property string|float $sale_price
 * @property string|float $profit_amount
 */
class TicketSale extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'entry_code',
        'customer_id',
        'airline_id',
        'airline_name',
        'route',
        'travel_date',
        'pnr_text',
        'ticket_number_text',
        'passenger_names',
        'supplier_id',
        'currency',
        'exchange_rate',
        'cost_price',
        'sale_price',
        'profit_amount',
        'payment_status',
        'invoice_id',
        'supplier_bill_id',
        'assigned_to',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'exchange_rate' => 'decimal:6',
            'cost_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'profit_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TicketSale $sale): void {
            if (blank($sale->entry_code)) {
                $sale->entry_code = 'TK-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });

        static::saving(function (TicketSale $sale): void {
            $sale->profit_amount = Money::sub($sale->sale_price, $sale->cost_price);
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
     * @return BelongsTo<Airline, $this>
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo<SupplierBill, $this>
     */
    public function supplierBill(): BelongsTo
    {
        return $this->belongsTo(SupplierBill::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
