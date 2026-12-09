<?php

namespace App\Modules\Hotels\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Hotels\Models\HotelVoucher;
use App\Modules\System\Support\Money;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HotelBookingService
{
    public function __construct(private readonly AccountingService $accounting) {}

    public function hasOverlap(HotelBooking $booking): bool
    {
        return HotelBooking::query()
            ->whereKeyNot($booking->id)
            ->where('customer_id', $booking->customer_id)
            ->where('hotel_id', $booking->hotel_id)
            ->where('status', '!=', 'cancelled')
            ->whereDate('check_in', '<', $booking->check_out)
            ->whereDate('check_out', '>', $booking->check_in)
            ->exists();
    }

    public function issueVoucherAndSyncFinance(HotelBooking $booking): HotelVoucher
    {
        return DB::transaction(function () use ($booking): HotelVoucher {
            $booking->refresh();

            $voucher = $booking->voucher ?? HotelVoucher::query()->create([
                'hotel_booking_id' => $booking->id,
                'issued_at' => now(),
                'issued_by' => Auth::id(),
                'terms' => "1. Present this voucher and valid passport at hotel reception.\n2. Standard check-in 15:00 / check-out 12:00 local time.\n3. Extras/minibar payable directly at property.",
            ]);

            if ($booking->invoice_id === null && Money::compare($booking->selling_price, '0') > 0) {
                $invoice = Invoice::query()->create([
                    'branch_id' => $booking->branch_id,
                    'customer_id' => $booking->customer_id,
                    'service_type' => 'hotel',
                    'billable_type' => $booking->getMorphClass(),
                    'billable_id' => $booking->id,
                    'invoice_date' => now()->toDateString(),
                    'due_date' => $booking->check_in->copy()->subDays(3)->toDateString(),
                    'currency' => $booking->currency,
                    'exchange_rate' => $booking->exchange_rate,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => $booking->assigned_to ?? Auth::id(),
                ]);

                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'service_type' => 'hotel',
                    'description' => "{$booking->hotel->name} — {$booking->rooms_count}x {$booking->room_type} ({$booking->nights}N, {$booking->meal_plan})",
                    'quantity' => 1,
                    'unit_price' => $booking->selling_price,
                    'cost_price' => $booking->buying_price,
                    'supplier_id' => $booking->supplier_id,
                    'sort_order' => 1,
                ]);

                $invoice = $this->accounting->recalculateInvoice($invoice);
                $booking->invoice_id = $invoice->id;
            }

            if ($booking->supplier_bill_id === null && $booking->supplier_id !== null && Money::compare($booking->buying_price, '0') > 0) {
                $bill = $this->accounting->recordSupplierBill([
                    'branch_id' => $booking->branch_id,
                    'supplier_id' => $booking->supplier_id,
                    'service_type' => 'hotel',
                    'billable_type' => $booking->getMorphClass(),
                    'billable_id' => $booking->id,
                    'reference_no' => $booking->supplier_confirmation_no ?: $booking->booking_code,
                    'bill_date' => now()->toDateString(),
                    'due_date' => $booking->check_in->toDateString(),
                    'currency' => $booking->currency,
                    'exchange_rate' => $booking->exchange_rate,
                    'amount' => $booking->buying_price,
                    'notes' => "Hotel Booking {$booking->booking_code} ({$booking->hotel->name})",
                ]);
                $booking->supplier_bill_id = $bill->id;
            }

            $booking->status = 'voucher_issued';
            $booking->saveQuietly();

            return $voucher;
        });
    }

    public function whatsappVoucherUrl(HotelVoucher $voucher): string
    {
        $customer = $voucher->booking->customer;
        $phone = preg_replace('/[^0-9]/', '', (string) ($customer->whatsapp ?: $customer->phone));
        $link = route('hotels.voucher.public', $voucher->share_token);
        $text = "Assalamu Alaikum {$customer->name}! Your Hotel Voucher ({$voucher->voucher_number}) for {$voucher->booking->hotel->name} is ready: {$link}";

        return "https://wa.me/{$phone}?text=".rawurlencode($text);
    }
}
