<?php

namespace App\Modules\Leads\Services;

use App\Modules\Leads\Models\Quotation;
use App\Modules\System\Support\Money;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    public function recalculate(Quotation $quotation): Quotation
    {
        return DB::transaction(function () use ($quotation): Quotation {
            $quotation->load('items');
            $subtotal = '0.00';

            foreach ($quotation->items as $item) {
                $lineTotal = Money::mul($item->quantity, $item->unit_price);
                if (Money::compare($item->total_price, $lineTotal) !== 0) {
                    $item->updateQuietly(['total_price' => $lineTotal]);
                }
                $subtotal = Money::add($subtotal, $lineTotal);
            }

            $afterDiscount = Money::sub($subtotal, $quotation->discount_amount);
            $total = Money::add($afterDiscount, $quotation->tax_amount);

            $quotation->updateQuietly([
                'subtotal' => $subtotal,
                'total_amount' => Money::compare($total, '0') < 0 ? '0.00' : $total,
            ]);

            return $quotation->refresh();
        });
    }

    public function whatsappShareUrl(Quotation $quotation): string
    {
        $rawPhone = '';
        if ($quotation->customer !== null) {
            $rawPhone = (string) ($quotation->customer->whatsapp ?: $quotation->customer->phone);
        } elseif ($quotation->lead !== null) {
            $rawPhone = (string) ($quotation->lead->whatsapp ?: $quotation->lead->phone);
        }
        $phone = preg_replace('/[^0-9]/', '', $rawPhone);
        $shareUrl = route('quotations.public', $quotation->share_token);
        $amount = Money::format($quotation->total_amount, $quotation->currency);
        $text = "Assalamu Alaikum! Here is your quotation ({$quotation->quote_number}) for {$quotation->title}. Total: {$amount}. View details: {$shareUrl}";

        return "https://wa.me/{$phone}?text=".rawurlencode($text);
    }
}
