<?php

namespace App\Modules\System\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportJob extends Model
{
    protected $fillable = [
        'branch_id',
        'user_id',
        'import_type',
        'filename',
        'file_path',
        'is_dry_run',
        'total_rows',
        'imported_rows',
        'failed_rows',
        'error_report',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_dry_run' => 'boolean',
            'error_report' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
