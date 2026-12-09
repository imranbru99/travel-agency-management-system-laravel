<?php

namespace App\Modules\Packages\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\System\Support\Money;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TourService
{
    public function __construct(private readonly AccountingService $accounting) {}

    public function calculateAndConfirm(TourBooking $booking, bool $generateInvoice = true): TourBooking
    {
        return DB::transaction(function () use ($booking, $generateInvoice): TourBooking {
            $booking->refresh();
            $pkg = $booking->package;

            $paxTotal = $booking->adults_count + $booking->children_count;
            if ($booking->departure !== null && $booking->status !== 'confirmed') {
                if ($booking->departure->seatsLeft() < $paxTotal) {
                    throw new InvalidArgumentException("Not enough seats left on departure {$booking->departure->departure_date->format('d M Y')}.");
                }
                $newBooked = $booking->departure->booked_seats + $paxTotal;
                $booking->departure->update([
                    'booked_seats' => $newBooked,
                    'status' => $newBooked >= $booking->departure->total_seats ? 'sold_out' : 'open',
                ]);
            }

            $base = Money::normalize($booking->base_amount);
            if (Money::compare($base, '0') <= 0) {
                $unit = ($booking->departure !== null && $booking->departure->override_price !== null)
                    ? $booking->departure->override_price
                    : $pkg->price_per_person;
                $adultsTotal = Money::mul((string) $booking->adults_count, $unit);
                $childTotal = Money::mul((string) $booking->children_count, $pkg->price_child);
                $base = Money::add($adultsTotal, $childTotal);
            }

            $addons = Money::normalize($booking->addons_amount);
            $discount = Money::normalize($booking->discount_amount);
            $tax = Money::normalize($booking->tax_amount);
            $total = Money::add(Money::sub(Money::add($base, $addons), $discount), $tax);
            if (Money::compare($total, '0') < 0) {
                $total = '0.00';
            }

            $cost = Money::add(
                Money::add($booking->supplier_cost_hotel, $booking->supplier_cost_transport),
                Money::add($booking->supplier_cost_guide, $booking->supplier_cost_activities)
            );
            if (Money::compare($cost, '0') <= 0 && Money::compare($pkg->cost_per_person, '0') > 0) {
                $cost = Money::mul((string) max(1, $paxTotal), $pkg->cost_per_person);
            }

            $profit = Money::sub($total, $cost);

            $booking->updateQuietly([
                'base_amount' => $base,
                'total_amount' => $total,
                'total_cost' => $cost,
                'profit_amount' => $profit,
                'status' => 'confirmed',
            ]);

            if ($generateInvoice && $booking->invoice_id === null && Money::compare($total, '0') > 0) {
                $invoice = Invoice::query()->create([
                    'branch_id' => $booking->branch_id,
                    'customer_id' => $booking->customer_id,
                    'service_type' => 'tour',
                    'billable_type' => $booking->getMorphClass(),
                    'billable_id' => $booking->id,
                    'invoice_date' => now()->toDateString(),
                    'due_date' => $booking->travel_date->copy()->subDays(7)->toDateString(),
                    'currency' => $booking->currency,
                    'exchange_rate' => $booking->exchange_rate,
                    'discount_amount' => $discount,
                    'tax_amount' => $tax,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => $booking->assigned_to ?? Auth::id(),
                ]);

                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'service_type' => 'tour',
                    'description' => "{$pkg->title} ({$booking->booking_code}) — {$booking->adults_count}A/{$booking->children_count}C",
                    'quantity' => 1,
                    'unit_price' => Money::add($base, $addons),
                    'cost_price' => $cost,
                    'supplier_id' => $booking->supplier_id,
                    'sort_order' => 1,
                ]);

                $invoice = $this->accounting->recalculateInvoice($invoice);
                $booking->updateQuietly(['invoice_id' => $invoice->id]);

                if ($booking->supplier_id !== null && Money::compare($cost, '0') > 0) {
                    $this->accounting->recordSupplierBill([
                        'branch_id' => $booking->branch_id,
                        'supplier_id' => $booking->supplier_id,
                        'service_type' => 'tour',
                        'billable_type' => $booking->getMorphClass(),
                        'billable_id' => $booking->id,
                        'reference_no' => $booking->booking_code,
                        'bill_date' => now()->toDateString(),
                        'due_date' => $booking->travel_date->toDateString(),
                        'currency' => $booking->currency,
                        'exchange_rate' => $booking->exchange_rate,
                        'amount' => $cost,
                    ]);
                }
            }

            return $booking->refresh();
        });
    }
}
