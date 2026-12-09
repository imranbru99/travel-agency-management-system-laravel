<?php

namespace App\Modules\Visa\Models;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Models\Country;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Traits\Auditable;
use App\Modules\Visa\Enums\VisaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property VisaStatus $status
 * @property Carbon|null $appointment_date
 * @property Carbon|null $biometric_date
 * @property Carbon|null $submission_date
 * @property Carbon|null $expected_result_date
 * @property Carbon|null $visa_issue_date
 * @property Carbon|null $visa_expiry_date
 * @property string|float $embassy_fee
 * @property string|float $service_charge
 * @property string|float $courier_fee
 * @property string|float $other_fee
 * @property string|float $supplier_cost
 * @property string|float $selling_price
 * @property string|float $profit_amount
 * @property string|float $exchange_rate
 */
class VisaFile extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'file_number',
        'customer_id',
        'visa_country_id',
        'country_id',
        'visa_type_id',
        'entry_type',
        'duration_days',
        'embassy_vfs',
        'processing_type',
        'embassy_fee',
        'service_charge',
        'courier_fee',
        'other_fee',
        'supplier_id',
        'supplier_cost',
        'selling_price',
        'profit_amount',
        'currency',
        'exchange_rate',
        'status',
        'completion_percent',
        'appointment_date',
        'biometric_date',
        'submission_date',
        'expected_result_date',
        'tracking_number',
        'visa_number',
        'visa_issue_date',
        'visa_expiry_date',
        'visa_copy_path',
        'notify_customer_on_change',
        'refund_on_rejection_rule',
        'officer_id',
        'invoice_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => VisaStatus::class,
            'embassy_fee' => 'decimal:2',
            'service_charge' => 'decimal:2',
            'courier_fee' => 'decimal:2',
            'other_fee' => 'decimal:2',
            'supplier_cost' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'profit_amount' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
            'appointment_date' => 'datetime',
            'biometric_date' => 'datetime',
            'submission_date' => 'date',
            'expected_result_date' => 'date',
            'visa_issue_date' => 'date',
            'visa_expiry_date' => 'date',
            'notify_customer_on_change' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (VisaFile $file): void {
            if (blank($file->file_number)) {
                $prefix = (string) app(SettingsService::class)->get('visa_prefix', 'VS');
                $file->file_number = $prefix.'-'.now()->format('Ym').'-'.strtoupper(Str::random(4));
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
     * @return BelongsTo<VisaCountry, $this>
     */
    public function visaCountry(): BelongsTo
    {
        return $this->belongsTo(VisaCountry::class);
    }

    /**
     * @return BelongsTo<Country, $this>
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * @return BelongsTo<VisaType, $this>
     */
    public function visaType(): BelongsTo
    {
        return $this->belongsTo(VisaType::class);
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return HasMany<VisaApplicant, $this>
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(VisaApplicant::class);
    }

    /**
     * @return HasMany<VisaDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(VisaDocument::class);
    }

    /**
     * @return HasMany<VisaStatusLog, $this>
     */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(VisaStatusLog::class)->latest('logged_at');
    }

    public function isSlaBreached(): bool
    {
        $terminal = [VisaStatus::APPROVED, VisaStatus::REJECTED, VisaStatus::DELIVERED, VisaStatus::CLOSED];
        if (in_array($this->status, $terminal, true)) {
            return false;
        }

        return $this->expected_result_date !== null && $this->expected_result_date->isPast();
    }
}
