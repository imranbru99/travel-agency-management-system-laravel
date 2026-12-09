<?php

namespace App\Modules\Leads\Models;

use App\Modules\System\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string|float $quantity
 * @property string|float $unit_price
 * @property string|float $cost_price
 * @property string|float $total_price
 */
class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
        'service_type',
        'description',
        'quantity',
        'unit_price',
        'cost_price',
        'total_price',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (QuotationItem $item): void {
            $item->total_price = Money::mul($item->quantity, $item->unit_price);
        });
    }

    /**
     * @return BelongsTo<Quotation, $this>
     */
    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }
}
