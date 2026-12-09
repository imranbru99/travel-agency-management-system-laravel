<?php

namespace App\Modules\Settings\Models;

use App\Modules\System\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'name_bn',
        'address',
        'address_bn',
        'phone',
        'email',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function localizedName(): string
    {
        if (app()->getLocale() === 'bn' && filled($this->name_bn)) {
            return (string) $this->name_bn;
        }

        return (string) $this->name;
    }
}
