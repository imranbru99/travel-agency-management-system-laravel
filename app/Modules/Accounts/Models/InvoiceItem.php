<?php

namespace App\Modules\Accounts\Models;

use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string|float $quantity
 * @property string|float $unit_price
 * @property string|float $cost_price
 * @property string|float $total_price
 */
class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'service_type',
        'description',
        'quantity',
        'unit_price',
        'cost_price',
        'total_price',
        'supplier_id',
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
        static::saving(function (InvoiceItem $item): void {
            $item->total_price = Money::mul($item->quantity, $item->unit_price);
        });
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
