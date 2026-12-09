<?php

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaCountry;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Services\VisaService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('auto-populates checklist from country template, tracks completion percent, and logs all status transitions', function () {
    $visaOfficer = User::where('email', 'visa@safaralbarakah.com')->firstOrFail();
    $customer = Customer::where('customer_code', 'CUST-2026-0001')->firstOrFail();
    $vc = VisaCountry::where('slug', 'uk-student-visa-tier4')->firstOrFail();

    $this->actingAs($visaOfficer);
    $service = app(VisaService::class);

    $file = VisaFile::create([
        'customer_id' => $customer->id,
        'visa_country_id' => $vc->id,
        'country_id' => $vc->country_id,
        'visa_type_id' => $vc->visa_type_id,
        'embassy_fee' => $vc->embassy_fee,
        'service_charge' => $vc->service_charge,
        'courier_fee' => $vc->courier_fee,
        'selling_price' => $vc->selling_price,
        'status' => VisaStatus::INQUIRY,
        'officer_id' => $visaOfficer->id,
        'notify_customer_on_change' => true,
    ]);

    $service->initializeFile($file);
    expect($file->documents()->count())->toBe($vc->checklistTemplates()->count());
    expect($file->completion_percent)->toBe(0);
    // Profit = 95000 - (59000 + 2500) = 33500
    expect((string) $file->profit_amount)->toBe('33500.00');

    // Mark half verified
    $docs = $file->documents()->get();
    foreach ($docs->take(3) as $doc) {
        $doc->update(['status' => 'verified', 'verified_by' => $visaOfficer->id]);
    }
    $service->recalculateCompletion($file);
    expect($file->refresh()->completion_percent)->toBe(50);

    // Move through statuses & notify customer user
    $service->transitionStatus($file, VisaStatus::DOCUMENTS_VERIFIED, 'All core docs checked', true);
    $service->transitionStatus($file, VisaStatus::SUBMITTED, 'Submitted at VFS', true);
    $service->transitionStatus($file, VisaStatus::APPROVED, 'UK Student Visa granted', true);

    expect($file->refresh()->status)->toBe(VisaStatus::APPROVED);
    expect($file->statusLogs()->count())->toBe(4);
    expect($customer->user->notifications()->count())->toBeGreaterThanOrEqual(3);
});

it('generates visa invoice and renders cover sheet, document receipt, and status slip PDFs', function () {
    $visaOfficer = User::where('email', 'visa@safaralbarakah.com')->firstOrFail();
    $file = VisaFile::where('file_number', 'VS-202612-0001')->firstOrFail();

    $this->actingAs($visaOfficer);
    $invoice = app(VisaService::class)->generateInvoice($file);
    expect((string) $invoice->total_amount)->toBe((string) $file->selling_price);
    expect($file->refresh()->invoice_id)->toBe($invoice->id);

    foreach (['cover-sheet', 'doc-receipt', 'status-slip'] as $docType) {
        $this->get(route('visa.pdf', [$file, $docType]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
});
