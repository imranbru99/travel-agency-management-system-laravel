<?php

namespace App\Modules\Customers\Models;

use App\Models\User;
use App\Modules\Settings\Models\Branch;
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
 * @property Carbon|null $passport_issue_date
 * @property Carbon|null $dob
 */
class Customer extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'user_id',
        'customer_code',
        'type',
        'company_name',
        'name',
        'name_bn',
        'phone',
        'whatsapp',
        'email',
        'address',
        'city',
        'nid_number',
        'nid_hash',
        'passport_number',
        'passport_hash',
        'passport_last4',
        'passport_issue_date',
        'passport_expiry_date',
        'passport_issue_place',
        'dob',
        'gender',
        'emergency_contact_name',
        'emergency_contact_phone',
        'photo',
        'source',
        'tags',
        'notes',
        'assigned_to',
        'gdpr_deletion_requested_at',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'nid_hash',
        'passport_hash',
    ];

    protected function casts(): array
    {
        return [
            'nid_number' => 'encrypted',
            'passport_number' => 'encrypted',
            'passport_issue_date' => 'date',
            'passport_expiry_date' => 'date',
            'dob' => 'date',
            'tags' => 'array',
            'gdpr_deletion_requested_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Customer $customer): void {
            if (blank($customer->customer_code)) {
                $customer->customer_code = 'CUST-'.now()->format('Y').'-'.strtoupper(Str::random(5));
            }
        });

        static::saving(function (Customer $customer): void {
            if ($customer->isDirty('passport_number')) {
                $customer->passport_hash = SensitiveHash::make($customer->passport_number);
                $customer->passport_last4 = SensitiveHash::lastDigits($customer->passport_number, 4);
            }
            if ($customer->isDirty('nid_number')) {
                $customer->nid_hash = SensitiveHash::make($customer->nid_number);
            }
        });
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return HasMany<CustomerDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    /**
     * @return HasMany<FamilyLink, $this>
     */
    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyLink::class, 'head_customer_id');
    }

    public function hasExpiringPassport(int $months = 6): bool
    {
        return $this->passport_expiry_date !== null
            && $this->passport_expiry_date->lessThanOrEqualTo(now()->addMonths($months));
    }
}
