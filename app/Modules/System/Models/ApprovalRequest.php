<?php

namespace App\Modules\System\Models;

use App\Models\User;
use App\Modules\Settings\Models\Branch;
use App\Modules\System\Enums\ApprovalStatus;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property ApprovalStatus $status
 */
class ApprovalRequest extends Model
{
    use Auditable;

    protected $fillable = [
        'branch_id',
        'action_type',
        'approvable_type',
        'approvable_id',
        'requested_by',
        'reviewed_by',
        'status',
        'amount',
        'currency',
        'reason',
        'review_note',
        'payload',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApprovalStatus::class,
            'amount' => 'decimal:2',
            'payload' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
