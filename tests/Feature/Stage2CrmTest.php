<?php

use App\Models\User;
use App\Modules\Customers\Enums\DocumentType;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Models\CustomerDocument;
use App\Modules\Customers\Services\CustomerService;
use App\Modules\Leads\Enums\LeadSource;
use App\Modules\Leads\Enums\LeadStatus;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Services\LeadService;
use App\Modules\System\Models\DocumentAccessLog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('encrypts customer passport and NID in database while detecting duplicates by hash', function () {
    $customer = Customer::where('customer_code', 'CUST-2026-0001')->firstOrFail();

    $rawRow = DB::table('customers')->where('id', $customer->id)->first();
    expect($rawRow->passport_number)->not->toBe('A04819283');
    expect($customer->passport_number)->toBe('A04819283');
    expect($customer->passport_last4)->toBe('9283');

    $duplicates = app(CustomerService::class)->findDuplicates(null, 'a0481 9283');
    expect($duplicates->pluck('id')->all())->toContain($customer->id);
});

it('creates a lead from website, notifies assigned staff, and converts to customer', function () {
    $service = app(LeadService::class);
    $lead = $service->createLead([
        'name' => 'Sadia Afrin',
        'phone' => '+8801799887766',
        'source' => LeadSource::WEBSITE->value,
        'interested_service' => 'umrah',
        'destination' => 'Ramadan Umrah',
    ]);

    expect($lead->status)->toBe(LeadStatus::NEW);
    expect($lead->assignedStaff)->not->toBeNull();
    expect($lead->assignedStaff->notifications()->count())->toBeGreaterThan(0);

    $customer = $service->convertToCustomer($lead);
    $lead->refresh();

    expect($lead->status)->toBe(LeadStatus::WON);
    expect($lead->converted_customer_id)->toBe($customer->id);
    expect($customer->phone)->toBe('+8801799887766');
});

it('serves private vault documents via signed URL and logs document access', function () {
    Storage::fake('private_vault');
    Storage::disk('private_vault')->put('customer-documents/passport.pdf', 'fake-pdf-content');

    $customer = Customer::where('customer_code', 'CUST-2026-0001')->firstOrFail();
    $doc = CustomerDocument::create([
        'customer_id' => $customer->id,
        'type' => DocumentType::PASSPORT,
        'title' => 'Passport Bio Page',
        'disk' => 'private_vault',
        'file_path' => 'customer-documents/passport.pdf',
        'original_filename' => 'passport.pdf',
    ]);

    $admin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $customerUser = User::where('email', 'customer@safaralbarakah.com')->firstOrFail();
    $contentUser = User::where('email', 'content@safaralbarakah.com')->firstOrFail();

    // Unsigned URL fails
    $this->actingAs($admin)->get("/vault/documents/{$doc->id}")->assertForbidden();

    // Signed URL works for admin and owning customer, denied for content manager
    $signedUrl = $doc->signedDownloadUrl();
    $this->actingAs($contentUser)->get($signedUrl)->assertForbidden();
    $this->actingAs($customerUser)->get($signedUrl)->assertOk();
    $this->actingAs($admin)->get($signedUrl)->assertOk();

    expect(DocumentAccessLog::where('document_id', $doc->id)->count())->toBe(2);
});

it('renders quotation public share page and PDF with accurate totals', function () {
    $quote = Quotation::where('quote_number', 'QT-202612-0001')->firstOrFail();
    // (2 * 16500) + (4 * 24000) = 33000 + 96000 = 129000 - 3000 discount = 126000
    expect((string) $quote->subtotal)->toBe('129000.00');
    expect((string) $quote->total_amount)->toBe('126000.00');

    $this->get(route('quotations.public', $quote->share_token))
        ->assertOk()
        ->assertSee('QT-202612-0001');

    $admin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $this->actingAs($admin)
        ->get(route('quotations.pdf', $quote))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('enforces row-level policy scoping for sales executives on leads', function () {
    $sales = User::where('email', 'sales@safaralbarakah.com')->firstOrFail();
    $visa = User::where('email', 'visa@safaralbarakah.com')->firstOrFail();

    $ownLead = Lead::where('assigned_to', $sales->id)->firstOrFail();
    $otherLead = Lead::where('assigned_to', $visa->id)->firstOrFail();

    expect($sales->can('view', $ownLead))->toBeTrue();
    expect($sales->can('view', $otherLead))->toBeFalse();
});
