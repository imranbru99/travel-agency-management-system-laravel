<?php

namespace App\Modules\Umrah\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\System\Support\Money;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahInstallment;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Models\UmrahRoom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class UmrahService
{
    public function __construct(private readonly AccountingService $accounting) {}

    public function enrollPassenger(UmrahPassenger $passenger, bool $createDefaultInstallments = true): UmrahPassenger
    {
        return DB::transaction(function () use ($passenger, $createDefaultInstallments): UmrahPassenger {
            $passenger->refresh();
            $group = $passenger->group;
            $pkg = $group->package;

            if (Money::compare($passenger->package_price, '0') <= 0) {
                $passenger->package_price = $pkg->priceForSharing($passenger->sharing_type);
            }
            if (Money::compare($passenger->cost_price, '0') <= 0) {
                $passenger->cost_price = $pkg->cost_per_pax;
            }

            $discount = Money::normalize($passenger->discount_amount);
            $net = Money::sub($passenger->package_price, $discount);
            if (Money::compare($net, '0') < 0) {
                $net = '0.00';
            }

            $due = Money::sub($net, $passenger->paid_amount);
            if (Money::compare($due, '0') < 0) {
                $due = '0.00';
            }

            $passenger->updateQuietly([
                'package_price' => Money::normalize($passenger->package_price),
                'cost_price' => Money::normalize($passenger->cost_price),
                'discount_amount' => $discount,
                'net_price' => $net,
                'due_amount' => $due,
            ]);

            if ($passenger->invoice_id === null && Money::compare($net, '0') > 0) {
                $invoice = Invoice::query()->create([
                    'branch_id' => $passenger->branch_id,
                    'customer_id' => $passenger->customer_id,
                    'service_type' => 'umrah',
                    'billable_type' => $passenger->getMorphClass(),
                    'billable_id' => $passenger->id,
                    'invoice_date' => now()->toDateString(),
                    'due_date' => $group->departure_date->copy()->subDays(15)->toDateString(),
                    'currency' => 'BDT',
                    'exchange_rate' => 1,
                    'discount_amount' => $discount,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => Auth::id(),
                ]);

                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'service_type' => 'umrah',
                    'description' => "{$pkg->name} — Group {$group->group_code} ({$passenger->sharing_type} sharing)",
                    'quantity' => 1,
                    'unit_price' => $passenger->package_price,
                    'cost_price' => $passenger->cost_price,
                    'supplier_id' => $group->supplier_id,
                    'sort_order' => 1,
                ]);

                $invoice = $this->accounting->recalculateInvoice($invoice);
                $passenger->updateQuietly(['invoice_id' => $invoice->id]);
            }

            if ($createDefaultInstallments && $passenger->installments()->count() === 0 && Money::compare($net, '0') > 0) {
                $inst1 = Money::div(Money::mul($net, '30'), '100');
                $inst2 = Money::div(Money::mul($net, '40'), '100');
                $inst3 = Money::sub($net, Money::add($inst1, $inst2));

                $rows = [
                    [1, 'Booking Advance (30%)', now()->addDays(2)->toDateString(), $inst1],
                    [2, 'Visa & Hotel Confirmation (40%)', $group->departure_date->copy()->subDays(30)->toDateString(), $inst2],
                    [3, 'Pre-Departure Final Balance (30%)', $group->departure_date->copy()->subDays(10)->toDateString(), $inst3],
                ];

                foreach ($rows as [$no, $title, $dueDate, $amount]) {
                    UmrahInstallment::query()->create([
                        'umrah_passenger_id' => $passenger->id,
                        'installment_no' => $no,
                        'title' => $title,
                        'due_date' => $dueDate,
                        'amount' => $amount,
                        'paid_amount' => '0.00',
                        'status' => 'pending',
                    ]);
                }
            }

            return $passenger->refresh();
        });
    }

    public function collectInstallment(
        UmrahInstallment $installment,
        string $amount,
        int $bankAccountId,
        string $paymentMethod = 'cash',
        ?string $referenceNo = null
    ): Receipt {
        return DB::transaction(function () use ($installment, $amount, $bankAccountId, $paymentMethod, $referenceNo): Receipt {
            $passenger = $installment->passenger;
            $normalized = Money::normalize($amount);

            $allocations = $passenger->invoice_id !== null ? [$passenger->invoice_id => $normalized] : [];

            $receipt = $this->accounting->recordReceipt([
                'branch_id' => $passenger->branch_id,
                'customer_id' => $passenger->customer_id,
                'bank_account_id' => $bankAccountId,
                'receipt_date' => now()->toDateString(),
                'payment_method' => $paymentMethod,
                'reference_no' => $referenceNo,
                'currency' => 'BDT',
                'amount' => $normalized,
                'notes' => "Umrah Installment #{$installment->installment_no} ({$passenger->passenger_code})",
            ], $allocations);

            $newPaid = Money::add($installment->paid_amount, $normalized);
            $status = Money::compare($newPaid, $installment->amount) >= 0 ? 'paid' : 'partial';

            $installment->update([
                'paid_amount' => $newPaid,
                'status' => $status,
                'paid_at' => now(),
                'receipt_id' => $receipt->id,
            ]);

            $totalPaid = Money::add($passenger->paid_amount, $normalized);
            $newDue = Money::sub($passenger->net_price, $totalPaid);
            if (Money::compare($newDue, '0') < 0) {
                $newDue = '0.00';
            }

            $passenger->updateQuietly([
                'paid_amount' => $totalPaid,
                'due_amount' => $newDue,
                'status' => Money::compare($newDue, '0') === 0 ? 'confirmed' : $passenger->status,
            ]);

            return $receipt;
        });
    }

    public function assignRoom(UmrahPassenger $passenger, UmrahRoom $room): UmrahPassenger
    {
        if ($room->umrah_group_id !== $passenger->umrah_group_id) {
            throw new InvalidArgumentException('Room belongs to a different Umrah group.');
        }

        if ($room->gender_rule === 'male' && $passenger->gender !== 'male') {
            throw new InvalidArgumentException("Room {$room->room_number} is restricted to Male pilgrims only.");
        }

        if ($room->gender_rule === 'female' && $passenger->gender !== 'female') {
            throw new InvalidArgumentException("Room {$room->room_number} is restricted to Female pilgrims only.");
        }

        $column = $room->city === 'madinah' ? 'madinah_room_id' : 'makkah_room_id';
        if ((int) $passenger->getAttribute($column) !== (int) $room->id) {
            if ($room->currentOccupantCount() >= $room->capacity) {
                throw new InvalidArgumentException("Room {$room->room_number} is already at full capacity ({$room->capacity}).");
            }
        }

        $passenger->update([$column => $room->id]);

        return $passenger->refresh();
    }

    /**
     * @return array{seats_total: int, seats_booked: int, seats_left: int, revenue: string, collected: string, due: string, supplier_cost: string, profit: string}
     */
    public function groupSummary(UmrahGroup $group): array
    {
        $active = $group->passengers()->where('status', '!=', 'cancelled')->get();
        $revenue = '0.00';
        $collected = '0.00';
        $due = '0.00';
        $paxCost = '0.00';

        foreach ($active as $p) {
            $revenue = Money::add($revenue, $p->net_price);
            $collected = Money::add($collected, $p->paid_amount);
            $due = Money::add($due, $p->due_amount);
            $paxCost = Money::add($paxCost, $p->cost_price);
        }

        $supplierCost = Money::compare($group->total_supplier_cost, '0') > 0
            ? Money::normalize($group->total_supplier_cost)
            : $paxCost;

        return [
            'seats_total' => $group->seat_count,
            'seats_booked' => $active->count(),
            'seats_left' => max(0, $group->seat_count - $active->count()),
            'revenue' => $revenue,
            'collected' => $collected,
            'due' => $due,
            'supplier_cost' => $supplierCost,
            'profit' => Money::sub($revenue, $supplierCost),
        ];
    }
}
