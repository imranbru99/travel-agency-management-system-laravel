<?php

namespace App\Modules\Umrah\Models;

use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Support\SensitiveHash;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon|null $passport_expiry_date
 * @property string|float $package_price
 * @property string|float $discount_amount
 * @property string|float $net_price
 * @property string|float $paid_amount
 * @property string|float $due_amount
 * @property string|float $cost_price
 */
class UmrahPassenger extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'umrah_group_id',
        'customer_id',
        'passenger_code',
        'sharing_type',
        'mahram_name',
        'mahram_relationship',
        'gender',
        'passport_number',
        'passport_last4',
        'passport_expiry_date',
        'vaccine_notes',
        'photo',
        'visa_status',
        'ticket_status',
        'makkah_room_id',
        'madinah_room_id',
        'bus_seat_no',
        'kit_issued',
        'doc_passport_collected',
        'doc_photos_collected',
        'doc_vaccine_collected',
        'doc_visa_copy',
        'doc_ticket_copy',
        'doc_completion_percent',
        'package_price',
        'discount_amount',
        'net_price',
        'paid_amount',
        'due_amount',
        'cost_price',
        'invoice_id',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'passport_number' => 'encrypted',
            'passport_expiry_date' => 'date',
            'kit_issued' => 'boolean',
            'doc_passport_collected' => 'boolean',
            'doc_photos_collected' => 'boolean',
            'doc_vaccine_collected' => 'boolean',
            'doc_visa_copy' => 'boolean',
            'doc_ticket_copy' => 'boolean',
            'package_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'net_price' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_amount' => 'decimal:2',
            'cost_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (UmrahPassenger $pax): void {
            if (blank($pax->passenger_code)) {
                $prefix = (string) app(SettingsService::class)->get('umrah_prefix', 'UM');
                $pax->passenger_code = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
            }
        });

        static::saving(function (UmrahPassenger $pax): void {
            if ($pax->isDirty('passport_number')) {
                $pax->passport_last4 = SensitiveHash::lastDigits($pax->passport_number, 4);
            }
            $docs = [
                $pax->doc_passport_collected,
                $pax->doc_photos_collected,
                $pax->doc_vaccine_collected,
                $pax->doc_visa_copy,
                $pax->doc_ticket_copy,
            ];
            $done = count(array_filter($docs));
            $pax->doc_completion_percent = (int) round(($done / 5) * 100);
        });
    }

    /**
     * @return BelongsTo<UmrahGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(UmrahGroup::class, 'umrah_group_id');
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<UmrahRoom, $this>
     */
    public function makkahRoom(): BelongsTo
    {
        return $this->belongsTo(UmrahRoom::class, 'makkah_room_id');
    }

    /**
     * @return BelongsTo<UmrahRoom, $this>
     */
    public function madinahRoom(): BelongsTo
    {
        return $this->belongsTo(UmrahRoom::class, 'madinah_room_id');
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return HasMany<UmrahInstallment, $this>
     */
    public function installments(): HasMany
    {
        return $this->hasMany(UmrahInstallment::class)->orderBy('installment_no');
    }
}
