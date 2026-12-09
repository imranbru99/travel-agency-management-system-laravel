<?php

namespace App\Modules\Customers\Models;

use App\Models\User;
use App\Modules\Customers\Enums\DocumentType;
use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\URL;

class CustomerDocument extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'type',
        'title',
        'disk',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'expiry_date',
        'is_verified',
        'verified_by',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'expiry_date' => 'date',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function signedDownloadUrl(int $minutes = 15): string
    {
        return URL::temporarySignedRoute(
            'vault.document.download',
            now()->addMinutes($minutes),
            ['document' => $this->id]
        );
    }
}
