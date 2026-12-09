<?php

namespace App\Modules\Tickets\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\System\Support\Money;
use App\Modules\Tickets\Models\TicketSale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketSaleService
{
    public function __construct(private readonly AccountingService $accounting) {}

    public function postToAccounts(TicketSale $sale): TicketSale
    {
        return DB::transaction(function () use ($sale): TicketSale {
            $sale->refresh();

            if ($sale->invoice_id === null && Money::compare($sale->sale_price, '0') > 0) {
                $invoice = Invoice::query()->create([
                    'branch_id' => $sale->branch_id,
                    'customer_id' => $sale->customer_id,
                    'service_type' => 'ticket_entry',
                    'billable_type' => $sale->getMorphClass(),
                    'billable_id' => $sale->id,
                    'invoice_date' => now()->toDateString(),
                    'due_date' => $sale->travel_date->toDateString(),
                    'currency' => $sale->currency,
                    'exchange_rate' => $sale->exchange_rate,
                    'status' => InvoiceStatus::SENT,
                    'assigned_to' => $sale->assigned_to ?? Auth::id(),
                ]);

                $airline = $sale->airline !== null ? $sale->airline->name : ($sale->airline_name ?: 'Airline');
                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'service_type' => 'ticket_entry',
                    'description' => "Air Ticket Entry: {$airline} ({$sale->route}) — PNR: {$sale->pnr_text}",
                    'quantity' => 1,
                    'unit_price' => $sale->sale_price,
                    'cost_price' => $sale->cost_price,
                    'supplier_id' => $sale->supplier_id,
                    'sort_order' => 1,
                ]);

                $invoice = $this->accounting->recalculateInvoice($invoice);
                $sale->invoice_id = $invoice->id;
            }

            if ($sale->supplier_bill_id === null && $sale->supplier_id !== null && Money::compare($sale->cost_price, '0') > 0) {
                $bill = $this->accounting->recordSupplierBill([
                    'branch_id' => $sale->branch_id,
                    'supplier_id' => $sale->supplier_id,
                    'service_type' => 'ticket_entry',
                    'billable_type' => $sale->getMorphClass(),
                    'billable_id' => $sale->id,
                    'reference_no' => $sale->pnr_text ?: $sale->entry_code,
                    'bill_date' => now()->toDateString(),
                    'due_date' => $sale->travel_date->toDateString(),
                    'currency' => $sale->currency,
                    'exchange_rate' => $sale->exchange_rate,
                    'amount' => $sale->cost_price,
                ]);
                $sale->supplier_bill_id = $bill->id;
            }

            $sale->saveQuietly();

            return $sale->refresh();
        });
    }
}
