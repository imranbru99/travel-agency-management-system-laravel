<?php

namespace App\Modules\Accounts\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Account;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Models\CashClosing;
use App\Modules\Accounts\Models\Commission;
use App\Modules\Accounts\Models\CreditNote;
use App\Modules\Accounts\Models\Expense;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Models\JournalEntry;
use App\Modules\Accounts\Models\JournalLine;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Accounts\Models\ReceiptAllocation;
use App\Modules\Leads\Enums\QuotationStatus;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\Suppliers\Models\SupplierPayment;
use App\Modules\System\Enums\ApprovalStatus;
use App\Modules\System\Models\ApprovalRequest;
use App\Modules\System\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AccountingService
{
    public function isPeriodLocked(Carbon|string $date): bool
    {
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);

        return CashClosing::query()
            ->where('is_locked', true)
            ->whereDate('closing_date', '>=', $carbon->toDateString())
            ->exists();
    }

    public function assertPeriodOpen(Carbon|string $date): void
    {
        if ($this->isPeriodLocked($date)) {
            throw new InvalidArgumentException('Accounting period is locked. Manager or Owner approval is required.');
        }
    }

    /**
     * @param  list<array{account_code?: string, account_id?: int, debit?: string|float|int, credit?: string|float|int, memo?: string}>  $lines
     */
    public function postJournal(
        Carbon|string $date,
        string $description,
        array $lines,
        ?Model $reference = null,
        ?int $branchId = null,
    ): JournalEntry {
        return DB::transaction(function () use ($date, $description, $lines, $reference, $branchId): JournalEntry {
            $totalDebit = '0.00';
            $totalCredit = '0.00';
            $resolvedLines = [];

            foreach ($lines as $line) {
                $debit = Money::normalize($line['debit'] ?? '0');
                $credit = Money::normalize($line['credit'] ?? '0');

                if (Money::compare($debit, '0') === 0 && Money::compare($credit, '0') === 0) {
                    continue;
                }

                $accountId = $line['account_id'] ?? null;
                if ($accountId === null && isset($line['account_code'])) {
                    $accountId = Account::query()->where('code', $line['account_code'])->value('id');
                }
                if ($accountId === null) {
                    throw new InvalidArgumentException('Account not found for journal line.');
                }

                $totalDebit = Money::add($totalDebit, $debit);
                $totalCredit = Money::add($totalCredit, $credit);

                $resolvedLines[] = [
                    'account_id' => (int) $accountId,
                    'debit' => $debit,
                    'credit' => $credit,
                    'memo' => $line['memo'] ?? null,
                ];
            }

            if (Money::compare($totalDebit, $totalCredit) !== 0) {
                throw new InvalidArgumentException("Unbalanced journal entry: Debit ({$totalDebit}) != Credit ({$totalCredit}).");
            }

            $entry = JournalEntry::query()->create([
                'branch_id' => $branchId ?? Auth::user()?->branch_id,
                'entry_date' => $date instanceof Carbon ? $date->toDateString() : $date,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'description' => $description,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'created_by' => Auth::id(),
            ]);

            foreach ($resolvedLines as $resolved) {
                JournalLine::query()->create([
                    'journal_entry_id' => $entry->id,
                    ...$resolved,
                ]);
            }

            return $entry;
        });
    }

    public function recalculateInvoice(Invoice $invoice, bool $postJournalIfMissing = true): Invoice
    {
        return DB::transaction(function () use ($invoice, $postJournalIfMissing): Invoice {
            $invoice->load(['items', 'allocations', 'creditNotes']);

            $subtotal = '0.00';
            $totalCost = '0.00';

            foreach ($invoice->items as $item) {
                $lineTotal = Money::mul($item->quantity, $item->unit_price);
                $lineCost = Money::mul($item->quantity, $item->cost_price);
                if (Money::compare($item->total_price, $lineTotal) !== 0) {
                    $item->updateQuietly(['total_price' => $lineTotal]);
                }
                $subtotal = Money::add($subtotal, $lineTotal);
                $totalCost = Money::add($totalCost, $lineCost);
            }

            $afterDiscount = Money::sub($subtotal, $invoice->discount_amount);
            $totalAmount = Money::add($afterDiscount, $invoice->tax_amount);
            if (Money::compare($totalAmount, '0') < 0) {
                $totalAmount = '0.00';
            }

            $paid = '0.00';
            foreach ($invoice->allocations as $alloc) {
                if ($alloc->receipt !== null && $alloc->receipt->status === 'posted') {
                    $paid = Money::add($paid, $alloc->allocated_amount);
                }
            }

            $credited = '0.00';
            foreach ($invoice->creditNotes as $cn) {
                if (in_array($cn->status, ['approved', 'applied'], true)) {
                    $credited = Money::add($credited, $cn->amount);
                }
            }

            $netTotal = Money::sub($totalAmount, $credited);
            if (Money::compare($netTotal, '0') < 0) {
                $netTotal = '0.00';
            }

            $due = Money::sub($netTotal, $paid);
            if (Money::compare($due, '0') < 0) {
                $due = '0.00';
            }

            $profit = Money::sub($netTotal, $totalCost);

            $status = $invoice->status;
            if ($status !== InvoiceStatus::VOID) {
                if (Money::compare($credited, $totalAmount) >= 0 && Money::compare($totalAmount, '0') > 0) {
                    $status = InvoiceStatus::REFUNDED;
                } elseif (Money::compare($due, '0') === 0 && Money::compare($totalAmount, '0') > 0) {
                    $status = InvoiceStatus::PAID;
                } elseif (Money::compare($paid, '0') > 0) {
                    $status = InvoiceStatus::PARTIAL;
                } elseif ($invoice->due_date !== null && $invoice->due_date->isPast() && Money::compare($due, '0') > 0) {
                    $status = InvoiceStatus::OVERDUE;
                } elseif ($status === InvoiceStatus::DRAFT && Money::compare($totalAmount, '0') > 0) {
                    $status = InvoiceStatus::SENT;
                }
            }

            $invoice->updateQuietly([
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'total_cost' => $totalCost,
                'profit_amount' => $profit,
                'status' => $status,
            ]);

            if (
                $postJournalIfMissing
                && $status !== InvoiceStatus::VOID
                && Money::compare($totalAmount, '0') > 0
                && ! JournalEntry::query()
                    ->where('reference_type', $invoice->getMorphClass())
                    ->where('reference_id', $invoice->id)
                    ->exists()
            ) {
                $baseTotal = Money::toBase($totalAmount, $invoice->exchange_rate);
                $revenueCode = $this->revenueAccountCode($invoice->service_type);

                $this->postJournal(
                    $invoice->invoice_date,
                    "Invoice {$invoice->invoice_number} ({$invoice->service_type})",
                    [
                        ['account_code' => '1200', 'debit' => $baseTotal, 'memo' => "AR - {$invoice->invoice_number}"],
                        ['account_code' => $revenueCode, 'credit' => $baseTotal, 'memo' => "Revenue - {$invoice->invoice_number}"],
                    ],
                    $invoice,
                    $invoice->branch_id
                );
            }

            $this->syncCommission($invoice->refresh());

            return $invoice->refresh();
        });
    }

    /**
     * Record a customer money receipt, allocate to invoices, update bank/cash balance, and post journal.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string|float|int>  $invoiceAllocations  Map of [invoice_id => amount]
     */
    public function recordReceipt(array $data, array $invoiceAllocations = []): Receipt
    {
        return DB::transaction(function () use ($data, $invoiceAllocations): Receipt {
            $receiptDate = (string) ($data['receipt_date'] ?? now()->toDateString());
            $this->assertPeriodOpen($receiptDate);

            $amount = Money::normalize($data['amount'] ?? '0');
            $exchangeRate = (string) ($data['exchange_rate'] ?? '1.000000');
            $bankAccount = isset($data['bank_account_id'])
                ? BankAccount::query()->find($data['bank_account_id'])
                : BankAccount::query()->where('type', $data['payment_method'] ?? 'cash')->first();

            $receipt = Receipt::query()->create([
                'branch_id' => $data['branch_id'] ?? Auth::user()?->branch_id,
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $bankAccount?->id,
                'receipt_date' => $receiptDate,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'reference_no' => $data['reference_no'] ?? null,
                'currency' => $data['currency'] ?? 'BDT',
                'exchange_rate' => $exchangeRate,
                'amount' => $amount,
                'unallocated_amount' => $amount,
                'is_refund' => (bool) ($data['is_refund'] ?? false),
                'proof_path' => $data['proof_path'] ?? null,
                'status' => 'posted',
                'notes' => $data['notes'] ?? null,
                'received_by' => $data['received_by'] ?? Auth::id(),
            ]);

            $remaining = $amount;
            foreach ($invoiceAllocations as $invoiceId => $allocAmount) {
                $alloc = Money::normalize($allocAmount);
                if (Money::compare($alloc, '0') <= 0) {
                    continue;
                }
                if (Money::compare($alloc, $remaining) > 0) {
                    $alloc = $remaining;
                }
                if (Money::compare($alloc, '0') <= 0) {
                    break;
                }

                ReceiptAllocation::query()->create([
                    'receipt_id' => $receipt->id,
                    'invoice_id' => (int) $invoiceId,
                    'allocated_amount' => $alloc,
                ]);

                $remaining = Money::sub($remaining, $alloc);

                $invoice = Invoice::query()->find($invoiceId);
                if ($invoice !== null) {
                    $this->recalculateInvoice($invoice);
                }
            }

            $receipt->updateQuietly(['unallocated_amount' => $remaining]);

            $baseAmount = Money::toBase($amount, $exchangeRate);
            if ($bankAccount !== null) {
                $newBalance = $receipt->is_refund
                    ? Money::sub($bankAccount->current_balance, $baseAmount)
                    : Money::add($bankAccount->current_balance, $baseAmount);
                $bankAccount->updateQuietly(['current_balance' => $newBalance]);
            }

            $cashAccountId = $bankAccount !== null ? $bankAccount->account_id : Account::query()->where('code', '1000')->value('id');
            if ($receipt->is_refund) {
                $this->postJournal(
                    $receipt->receipt_date,
                    "Customer Refund {$receipt->receipt_number}",
                    [
                        ['account_code' => '1200', 'debit' => $baseAmount, 'memo' => "Refund AR - {$receipt->receipt_number}"],
                        ['account_id' => (int) $cashAccountId, 'credit' => $baseAmount, 'memo' => "Cash/Bank Out - {$receipt->receipt_number}"],
                    ],
                    $receipt,
                    $receipt->branch_id
                );
            } else {
                $this->postJournal(
                    $receipt->receipt_date,
                    "Money Receipt {$receipt->receipt_number}",
                    [
                        ['account_id' => (int) $cashAccountId, 'debit' => $baseAmount, 'memo' => "Collection - {$receipt->receipt_number}"],
                        ['account_code' => '1200', 'credit' => $baseAmount, 'memo' => "AR Settlement - {$receipt->receipt_number}"],
                    ],
                    $receipt,
                    $receipt->branch_id
                );
            }

            return $receipt->refresh();
        });
    }

    public function issueCreditNote(Invoice $invoice, string $amount, string $reason, bool $autoApprove = false): CreditNote
    {
        return DB::transaction(function () use ($invoice, $amount, $reason, $autoApprove): CreditNote {
            $normalized = Money::normalize($amount);
            $canApprove = $autoApprove || (Auth::user()?->can('invoices.approve') ?? false);

            $creditNote = CreditNote::query()->create([
                'branch_id' => $invoice->branch_id,
                'invoice_id' => $invoice->id,
                'customer_id' => $invoice->customer_id,
                'issue_date' => now()->toDateString(),
                'amount' => $normalized,
                'currency' => $invoice->currency,
                'exchange_rate' => $invoice->exchange_rate,
                'reason' => $reason,
                'status' => $canApprove ? 'applied' : 'pending_approval',
                'approved_by' => $canApprove ? Auth::id() : null,
                'created_by' => Auth::id(),
            ]);

            if ($canApprove) {
                $this->applyApprovedCreditNote($creditNote);
            } else {
                ApprovalRequest::query()->create([
                    'branch_id' => $invoice->branch_id,
                    'action_type' => 'refund',
                    'approvable_type' => $creditNote->getMorphClass(),
                    'approvable_id' => $creditNote->id,
                    'requested_by' => Auth::id() ?? 1,
                    'status' => ApprovalStatus::PENDING,
                    'amount' => $normalized,
                    'currency' => $invoice->currency,
                    'reason' => $reason,
                ]);
            }

            return $creditNote;
        });
    }

    public function applyApprovedCreditNote(CreditNote $creditNote): CreditNote
    {
        return DB::transaction(function () use ($creditNote): CreditNote {
            $creditNote->update([
                'status' => 'applied',
                'approved_by' => Auth::id() ?? $creditNote->approved_by,
            ]);

            $baseAmount = Money::toBase($creditNote->amount, $creditNote->exchange_rate);
            $this->postJournal(
                $creditNote->issue_date,
                "Credit Note / Refund {$creditNote->credit_note_number}",
                [
                    ['account_code' => '4090', 'debit' => $baseAmount, 'memo' => "Sales Refund - {$creditNote->credit_note_number}"],
                    ['account_code' => '1200', 'credit' => $baseAmount, 'memo' => "AR Credit - {$creditNote->credit_note_number}"],
                ],
                $creditNote,
                $creditNote->branch_id
            );

            $this->recalculateInvoice($creditNote->invoice);

            return $creditNote->refresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordSupplierBill(array $data): SupplierBill
    {
        return DB::transaction(function () use ($data): SupplierBill {
            $billDate = (string) ($data['bill_date'] ?? now()->toDateString());
            $amount = Money::normalize($data['amount'] ?? '0');
            $exchangeRate = (string) ($data['exchange_rate'] ?? '1.000000');

            $bill = SupplierBill::query()->create([
                'branch_id' => $data['branch_id'] ?? Auth::user()?->branch_id,
                'supplier_id' => $data['supplier_id'],
                'reference_no' => $data['reference_no'] ?? null,
                'service_type' => $data['service_type'] ?? 'hotel',
                'billable_type' => $data['billable_type'] ?? null,
                'billable_id' => $data['billable_id'] ?? null,
                'bill_date' => $billDate,
                'due_date' => $data['due_date'] ?? null,
                'currency' => $data['currency'] ?? 'BDT',
                'exchange_rate' => $exchangeRate,
                'amount' => $amount,
                'paid_amount' => '0.00',
                'due_amount' => $amount,
                'status' => 'open',
                'notes' => $data['notes'] ?? null,
            ]);

            $baseAmount = Money::toBase($amount, $exchangeRate);
            $cogsCode = $this->cogsAccountCode($bill->service_type);

            $this->postJournal(
                $bill->bill_date,
                "Supplier Bill {$bill->bill_number}",
                [
                    ['account_code' => $cogsCode, 'debit' => $baseAmount, 'memo' => "Supplier Cost - {$bill->bill_number}"],
                    ['account_code' => '2000', 'credit' => $baseAmount, 'memo' => "Accounts Payable - {$bill->bill_number}"],
                ],
                $bill,
                $bill->branch_id
            );

            return $bill;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordSupplierPayment(array $data): SupplierPayment
    {
        return DB::transaction(function () use ($data): SupplierPayment {
            $paymentDate = (string) ($data['payment_date'] ?? now()->toDateString());
            $this->assertPeriodOpen($paymentDate);

            $amount = Money::normalize($data['amount'] ?? '0');
            $exchangeRate = (string) ($data['exchange_rate'] ?? '1.000000');
            $bankAccount = isset($data['bank_account_id'])
                ? BankAccount::query()->find($data['bank_account_id'])
                : BankAccount::query()->first();

            $payment = SupplierPayment::query()->create([
                'branch_id' => $data['branch_id'] ?? Auth::user()?->branch_id,
                'supplier_id' => $data['supplier_id'],
                'supplier_bill_id' => $data['supplier_bill_id'] ?? null,
                'bank_account_id' => $bankAccount?->id,
                'payment_date' => $paymentDate,
                'payment_method' => $data['payment_method'] ?? 'bank',
                'reference_no' => $data['reference_no'] ?? null,
                'currency' => $data['currency'] ?? 'BDT',
                'exchange_rate' => $exchangeRate,
                'amount' => $amount,
                'is_advance' => (bool) ($data['is_advance'] ?? false),
                'proof_path' => $data['proof_path'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($payment->supplier_bill_id !== null) {
                $bill = SupplierBill::query()->find($payment->supplier_bill_id);
                if ($bill !== null) {
                    $newPaid = Money::add($bill->paid_amount, $amount);
                    $newDue = Money::sub($bill->amount, $newPaid);
                    if (Money::compare($newDue, '0') < 0) {
                        $newDue = '0.00';
                    }
                    $status = Money::compare($newDue, '0') === 0 ? 'paid' : 'partial';
                    $bill->update([
                        'paid_amount' => $newPaid,
                        'due_amount' => $newDue,
                        'status' => $status,
                    ]);
                }
            }

            $baseAmount = Money::toBase($amount, $exchangeRate);
            if ($bankAccount !== null) {
                $bankAccount->updateQuietly([
                    'current_balance' => Money::sub($bankAccount->current_balance, $baseAmount),
                ]);
            }

            $cashAccountId = $bankAccount !== null ? $bankAccount->account_id : Account::query()->where('code', '1000')->value('id');
            $debitCode = $payment->is_advance ? '1300' : '2000';

            $this->postJournal(
                $payment->payment_date,
                "Supplier Payment {$payment->payment_number}",
                [
                    ['account_code' => $debitCode, 'debit' => $baseAmount, 'memo' => "Supplier Payment - {$payment->payment_number}"],
                    ['account_id' => (int) $cashAccountId, 'credit' => $baseAmount, 'memo' => "Bank/Cash Out - {$payment->payment_number}"],
                ],
                $payment,
                $payment->branch_id
            );

            return $payment;
        });
    }

    public function postApprovedExpense(Expense $expense): Expense
    {
        return DB::transaction(function () use ($expense): Expense {
            $this->assertPeriodOpen($expense->expense_date);

            $expense->update([
                'status' => 'paid',
                'approved_by' => Auth::id() ?? $expense->approved_by,
            ]);

            $baseAmount = Money::toBase($expense->amount, $expense->exchange_rate);
            $bankAccount = $expense->bankAccount ?? BankAccount::query()->first();

            if ($bankAccount !== null) {
                $bankAccount->updateQuietly([
                    'current_balance' => Money::sub($bankAccount->current_balance, $baseAmount),
                ]);
            }

            $expenseAccountId = ($expense->category !== null && $expense->category->account_id !== null)
                ? $expense->category->account_id
                : Account::query()->where('code', '6090')->value('id');
            $cashAccountId = $bankAccount !== null ? $bankAccount->account_id : Account::query()->where('code', '1000')->value('id');

            $this->postJournal(
                $expense->expense_date,
                "Expense {$expense->voucher_number}: {$expense->title}",
                [
                    ['account_id' => (int) $expenseAccountId, 'debit' => $baseAmount, 'memo' => $expense->title],
                    ['account_id' => (int) $cashAccountId, 'credit' => $baseAmount, 'memo' => $expense->voucher_number],
                ],
                $expense,
                $expense->branch_id
            );

            return $expense->refresh();
        });
    }

    public function convertQuotationToInvoice(Quotation $quotation): Invoice
    {
        return DB::transaction(function () use ($quotation): Invoice {
            if ($quotation->customer_id === null) {
                throw new InvalidArgumentException('Quotation must be linked to a Customer before converting to an Invoice.');
            }

            $quotation->load('items');

            $invoice = Invoice::query()->create([
                'branch_id' => $quotation->branch_id,
                'customer_id' => $quotation->customer_id,
                'quotation_id' => $quotation->id,
                'service_type' => $quotation->items->count() === 1 ? $quotation->items->first()->service_type : 'multi',
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'currency' => $quotation->currency,
                'exchange_rate' => $quotation->exchange_rate,
                'discount_amount' => $quotation->discount_amount,
                'tax_amount' => $quotation->tax_amount,
                'status' => InvoiceStatus::SENT,
                'terms' => $quotation->terms,
                'notes' => $quotation->notes,
                'assigned_to' => $quotation->assigned_to ?? Auth::id(),
            ]);

            foreach ($quotation->items as $item) {
                InvoiceItem::query()->create([
                    'invoice_id' => $invoice->id,
                    'service_type' => $item->service_type,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'cost_price' => $item->cost_price,
                    'sort_order' => $item->sort_order,
                ]);
            }

            $quotation->update(['status' => QuotationStatus::CONVERTED]);

            return $this->recalculateInvoice($invoice);
        });
    }

    public function recordDailyClosing(
        BankAccount $bankAccount,
        string $date,
        string $actualClosing,
        ?string $mismatchNote = null,
        bool $lock = true
    ): CashClosing {
        return DB::transaction(function () use ($bankAccount, $date, $actualClosing, $mismatchNote, $lock): CashClosing {
            $previous = CashClosing::query()
                ->where('bank_account_id', $bankAccount->id)
                ->whereDate('closing_date', '<', $date)
                ->orderByDesc('closing_date')
                ->first();

            $opening = $previous ? Money::normalize($previous->actual_closing) : Money::normalize($bankAccount->opening_balance);

            $inflow = (string) Receipt::query()
                ->where('bank_account_id', $bankAccount->id)
                ->where('status', 'posted')
                ->where('is_refund', false)
                ->whereDate('receipt_date', $date)
                ->sum('amount');

            $refundsOut = (string) Receipt::query()
                ->where('bank_account_id', $bankAccount->id)
                ->where('status', 'posted')
                ->where('is_refund', true)
                ->whereDate('receipt_date', $date)
                ->sum('amount');

            $supplierOut = (string) SupplierPayment::query()
                ->where('bank_account_id', $bankAccount->id)
                ->whereDate('payment_date', $date)
                ->sum('amount');

            $expenseOut = (string) Expense::query()
                ->where('bank_account_id', $bankAccount->id)
                ->where('status', 'paid')
                ->whereDate('expense_date', $date)
                ->sum('amount');

            $totalOut = Money::add(Money::add($refundsOut, $supplierOut), $expenseOut);
            $expected = Money::sub(Money::add($opening, $inflow), $totalOut);
            $actual = Money::normalize($actualClosing);
            $mismatch = Money::sub($actual, $expected);

            return CashClosing::query()->updateOrCreate(
                ['bank_account_id' => $bankAccount->id, 'closing_date' => $date],
                [
                    'branch_id' => $bankAccount->branch_id,
                    'opening_balance' => $opening,
                    'total_in' => Money::normalize($inflow),
                    'total_out' => $totalOut,
                    'expected_closing' => $expected,
                    'actual_closing' => $actual,
                    'mismatch_amount' => $mismatch,
                    'mismatch_note' => $mismatchNote,
                    'is_locked' => $lock,
                    'closed_by' => Auth::id(),
                ]
            );
        });
    }

    private function syncCommission(Invoice $invoice): void
    {
        if ($invoice->assigned_to === null || $invoice->status === InvoiceStatus::VOID) {
            return;
        }

        $staff = $invoice->assignedStaff;
        if ($staff === null || Money::compare($staff->commission_rate, '0') <= 0) {
            return;
        }

        $base = Money::compare($invoice->profit_amount, '0') > 0 ? $invoice->profit_amount : '0.00';
        $rate = Money::normalize($staff->commission_rate);
        $amount = Money::div(Money::mul($base, $rate), '100');

        Commission::query()->updateOrCreate(
            ['invoice_id' => $invoice->id, 'user_id' => $staff->id],
            [
                'branch_id' => $invoice->branch_id,
                'service_type' => $invoice->service_type,
                'period_month' => $invoice->invoice_date->format('Y-m'),
                'base_amount' => $base,
                'commission_rate' => $rate,
                'commission_amount' => $amount,
            ]
        );
    }

    private function revenueAccountCode(string $serviceType): string
    {
        return match ($serviceType) {
            'visa' => '4010',
            'umrah' => '4020',
            'tour', 'tour_package' => '4030',
            'hotel' => '4040',
            'ticket_entry' => '4050',
            default => '4000',
        };
    }

    private function cogsAccountCode(string $serviceType): string
    {
        return match ($serviceType) {
            'visa' => '5010',
            'umrah' => '5020',
            'tour', 'tour_package' => '5030',
            'hotel' => '5040',
            'ticket_entry' => '5050',
            default => '5000',
        };
    }
}
