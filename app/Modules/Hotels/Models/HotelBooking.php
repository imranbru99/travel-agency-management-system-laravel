<?php

namespace App\Modules\Hotels\Models;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\System\Support\Money;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon|null $check_in
 * @property Carbon|null $check_out
 * @property string|float $exchange_rate
 * @property string|float $buying_price
 * @property string|float $selling_price
 * @property string|float $profit_amount
 * @property string|float $cancellation_charge
 */
class HotelBooking extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'booking_code',
        'customer_id',
        'hotel_id',
        'supplier_id',
        'room_type',
        'rooms_count',
        'meal_plan',
        'check_in',
        'check_out',
        'nights',
        'adults_count',
        'children_count',
        'guest_names',
        'special_requests',
        'supplier_confirmation_no',
        'currency',
        'exchange_rate',
        'buying_price',
        'selling_price',
        'profit_amount',
        'cancellation_charge',
        'status',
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
            'check_in' => 'date',
            'check_out' => 'date',
            'guest_names' => 'array',
            'exchange_rate' => 'decimal:6',
            'buying_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'profit_amount' => 'decimal:2',
            'cancellation_charge' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (HotelBooking $booking): void {
            if (blank($booking->booking_code)) {
                $prefix = (string) app(SettingsService::class)->get('hotel_prefix', 'HB');
                $booking->booking_code = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });

        static::saving(function (HotelBooking $booking): void {
            if ($booking->check_in !== null && $booking->check_out !== null) {
                $booking->nights = max(1, (int) $booking->check_in->diffInDays($booking->check_out));
            }
            $booking->profit_amount = Money::sub($booking->selling_price, $booking->buying_price);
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
     * @return BelongsTo<Hotel, $this>
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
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

    /**
     * @return HasOne<HotelVoucher, $this>
     */
    public function voucher(): HasOne
    {
        return $this->hasOne(HotelVoucher::class);
    }
}
