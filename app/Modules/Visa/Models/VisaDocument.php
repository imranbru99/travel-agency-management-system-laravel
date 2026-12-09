<?php

namespace App\Modules\Visa\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $verified_at
 */
class VisaDocument extends Model
{
    protected $fillable = [
        'visa_file_id',
        'checklist_template_id',
        'title',
        'is_mandatory',
        'status',
        'disk',
        'file_path',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
            'verified_at' => 'datetime',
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
     * @return BelongsTo<VisaChecklistTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(VisaChecklistTemplate::class, 'checklist_template_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
