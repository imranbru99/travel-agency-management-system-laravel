<?php

namespace App\Modules\Packages\Models;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon $travel_date
 * @property string|float $base_amount
 * @property string|float $addons_amount
 * @property string|float $discount_amount
 * @property string|float $tax_amount
 * @property string|float $total_amount
 * @property string|float $supplier_cost_hotel
 * @property string|float $supplier_cost_transport
 * @property string|float $supplier_cost_guide
 * @property string|float $supplier_cost_activities
 * @property string|float $total_cost
 * @property string|float $profit_amount
 * @property string|float $exchange_rate
 */
class TourBooking extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'booking_code',
        'tour_package_id',
        'tour_departure_id',
        'customer_id',
        'travel_date',
        'adults_count',
        'children_count',
        'travelers',
        'add_ons',
        'base_amount',
        'addons_amount',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'supplier_cost_hotel',
        'supplier_cost_transport',
        'supplier_cost_guide',
        'supplier_cost_activities',
        'total_cost',
        'profit_amount',
        'currency',
        'exchange_rate',
        'supplier_id',
        'invoice_id',
        'status',
        'assigned_to',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'travelers' => 'array',
            'add_ons' => 'array',
            'base_amount' => 'decimal:2',
            'addons_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'supplier_cost_hotel' => 'decimal:2',
            'supplier_cost_transport' => 'decimal:2',
            'supplier_cost_guide' => 'decimal:2',
            'supplier_cost_activities' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'profit_amount' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TourBooking $booking): void {
            if (blank($booking->booking_code)) {
                $prefix = (string) app(SettingsService::class)->get('tour_prefix', 'TP');
                $booking->booking_code = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });
    }

    /**
     * @return BelongsTo<TourPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    /**
     * @return BelongsTo<TourDeparture, $this>
     */
    public function departure(): BelongsTo
    {
        return $this->belongsTo(TourDeparture::class, 'tour_departure_id');
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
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
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
