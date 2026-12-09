<?php

use App\Models\User;
use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\JournalEntry;
use App\Modules\Accounts\Models\JournalLine;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Models\ApprovalRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('maintains balanced double-entry journal lines across all posted transactions', function () {
    expect(JournalEntry::count())->toBeGreaterThan(0);

    $totalDebit = (string) JournalLine::sum('debit');
    $totalCredit = (string) JournalLine::sum('credit');

    expect((float) $totalDebit)->toBe((float) $totalCredit);
    expect((float) $totalDebit)->toBeGreaterThan(0);
});

it('reconciles invoice totals, receipt allocations, credit notes, and supplier payables accurately', function () {
    $inv1 = Invoice::where('invoice_number', 'INV-202612-0001')->firstOrFail();
    // 2 * 215000 = 430000; paid 250000; due 180000; cost 370000; profit 60000
    expect((string) $inv1->total_amount)->toBe('430000.00');
    expect((string) $inv1->paid_amount)->toBe('250000.00');
    expect((string) $inv1->due_amount)->toBe('180000.00');
    expect((string) $inv1->profit_amount)->toBe('60000.00');
    expect($inv1->status)->toBe(InvoiceStatus::PARTIAL);

    $inv2 = Invoice::where('invoice_number', 'INV-202612-0002')->firstOrFail();
    expect($inv2->status)->toBe(InvoiceStatus::PAID);
    expect((string) $inv2->due_amount)->toBe('0.00');

    // Supplier payable balance: 370000 billed - 200000 paid = 170000
    $haramain = Supplier::where('supplier_code', 'SUP-HARAMAIN')->firstOrFail();
    expect($haramain->payableBalance())->toBe('170000.00');
});

it('routes refunds through manager approval for sales staff and applies when approved', function () {
    $sales = User::where('email', 'sales@safaralbarakah.com')->firstOrFail();
    $manager = User::where('email', 'manager@safaralbarakah.com')->firstOrFail();
    $inv1 = Invoice::where('invoice_number', 'INV-202612-0001')->firstOrFail();

    $this->actingAs($sales);
    $cn = app(AccountingService::class)->issueCreditNote($inv1, '30000.00', 'Room downgrade adjustment');

    expect($cn->status)->toBe('pending_approval');
    expect(ApprovalRequest::where('action_type', 'refund')->where('approvable_id', $cn->id)->exists())->toBeTrue();

    // Manager approves
    $this->actingAs($manager);
    app(AccountingService::class)->applyApprovedCreditNote($cn);
    $inv1->refresh();

    // 430000 - 30000 credit - 250000 paid = 150000 due
    expect((string) $inv1->due_amount)->toBe('150000.00');
});

it('converts an accepted quotation into an invoice and generates invoice & receipt PDFs', function () {
    $admin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $quote = Quotation::where('quote_number', 'QT-202612-0001')->firstOrFail();

    $this->actingAs($admin);
    $invoice = app(AccountingService::class)->convertQuotationToInvoice($quote);

    expect((string) $invoice->total_amount)->toBe('126000.00');
    expect($quote->refresh()->status->value)->toBe('converted');

    $this->get(route('invoices.pdf', $invoice))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $receipt = Receipt::firstOrFail();
    $this->get(route('receipts.pdf', $receipt))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('locks closed periods via daily cash closing', function () {
    $accounting = app(AccountingService::class);
    $cash = BankAccount::where('type', 'cash')->firstOrFail();
    $closingDate = now()->subDays(1)->toDateString();

    $closing = $accounting->recordDailyClosing($cash, $closingDate, '287000.00', 'Verified cash box', true);
    expect($closing->is_locked)->toBeTrue();
    expect($accounting->isPeriodLocked($closingDate))->toBeTrue();

    expect(fn () => $accounting->assertPeriodOpen($closingDate))->toThrow(InvalidArgumentException::class);
});
