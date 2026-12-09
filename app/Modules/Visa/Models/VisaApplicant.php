<?php

namespace App\Modules\Visa\Models;

use App\Modules\Customers\Models\Customer;
use App\Modules\System\Support\SensitiveHash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $passport_expiry_date
 * @property Carbon|null $dob
 */
class VisaApplicant extends Model
{
    protected $fillable = [
        'visa_file_id',
        'customer_id',
        'full_name',
        'relationship',
        'passport_number',
        'passport_last4',
        'passport_expiry_date',
        'dob',
        'visa_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'passport_number' => 'encrypted',
            'passport_expiry_date' => 'date',
            'dob' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (VisaApplicant $applicant): void {
            if ($applicant->isDirty('passport_number')) {
                $applicant->passport_last4 = SensitiveHash::lastDigits($applicant->passport_number, 4);
            }
        });
    }

    /**
     * @return BelongsTo<VisaFile, $this>
     */
    public function visaFile(): BelongsTo
    {
        return $this->belongsTo(VisaFile::class);
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
