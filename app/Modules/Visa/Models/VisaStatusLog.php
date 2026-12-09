<?php

namespace App\Modules\Visa\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $logged_at
 */
class VisaStatusLog extends Model
{
    protected $fillable = [
        'visa_file_id',
        'from_status',
        'to_status',
        'user_id',
        'note',
        'notified_customer',
        'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'notified_customer' => 'boolean',
            'logged_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<VisaFile, $this>
     */
    public function visaFile(): BelongsTo
    {
        return $this->belongsTo(VisaFile::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
