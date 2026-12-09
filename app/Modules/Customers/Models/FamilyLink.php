<?php

namespace App\Modules\Customers\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyLink extends Model
{
    protected $fillable = [
        'head_customer_id',
        'member_customer_id',
        'relationship',
        'notes',
    ];

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function head(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'head_customer_id');
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'member_customer_id');
    }
}
