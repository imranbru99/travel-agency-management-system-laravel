<?php

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Reports\Services\ReportService;
use App\Modules\System\Services\CommunicationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('reconciles trial balance, income statement, balance sheet, and service-wise sales with real transactions', function () {
    $reports = app(ReportService::class);
    $from = now()->startOfYear()->toDateString();
    $to = now()->addDays(5)->toDateString();

    $trial = $reports->trialBalance($to);
    expect($trial['total_debit'])->toBe($trial['total_credit']);
    expect((float) $trial['total_debit'])->toBeGreaterThan(0);

    $balanceSheet = $reports->balanceSheet($to);
    expect($balanceSheet['assets'])->toBe($balanceSheet['liabilities_and_equity']);

    $summary = $reports->periodSummary($from, $to);
    $rawSales = (float) Invoice::where('status', '!=', 'void')->sum('total_amount');
    expect((float) $summary['sales'])->toBe($rawSales);
});

it('exports financial reports to PDF and CSV and blocks unauthorized roles', function () {
    $accountant = User::where('email', 'accountant@safaralbarakah.com')->firstOrFail();
    $telecaller = User::where('email', 'telecaller@safaralbarakah.com')->firstOrFail();

    $this->actingAs($telecaller)
        ->get(route('reports.export', ['trial-balance', 'pdf']))
        ->assertForbidden();

    $this->actingAs($accountant)
        ->get(route('reports.export', ['trial-balance', 'pdf']))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($accountant)
        ->get(route('reports.export', ['service-profit', 'csv']))
        ->assertOk();
});

it('renders SMS/WhatsApp templates, logs SMS dispatch, and runs scheduled alert commands', function () {
    $comms = app(CommunicationService::class);
    $log = $comms->sendSmsFromTemplate('+8801711223344', 'visa_status_updated', [
        'customer_name' => 'Dr. Kamal',
        'file_number' => 'VS-202612-0001',
        'status' => 'Approved',
    ]);

    expect($log->status)->toBe('sent');
    expect($log->message)->toContain('VS-202612-0001');

    $wa = $comms->whatsappLink('+8801711223344', 'due_reminder', ['customer_name' => 'Dr. Kamal', 'due_amount' => '৳180,000']);
    expect($wa)->toStartWith('https://wa.me/8801711223344?text=');

    $this->artisan('tams:check-alerts')->assertSuccessful();
    $this->artisan('tams:daily-owner-summary')->assertSuccessful();
});
