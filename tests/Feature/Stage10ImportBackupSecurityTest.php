<?php

use App\Filament\Pages\BackupManagerPage;
use App\Filament\Pages\FinancialReportsCenter;
use App\Filament\Pages\ManageSettings;
use App\Filament\Pages\SupplierStatementPage;
use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\System\Services\BackupService;
use App\Modules\System\Services\ImportCenterService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('validates CSV imports in dry-run mode with clear row errors and imports valid rows in live mode', function () {
    $csvPath = storage_path('app/private/test-customers-import.csv');
    @mkdir(dirname($csvPath), 0777, true);
    file_put_contents($csvPath, implode("\n", [
        'name,phone,email,type,passport_number,passport_expiry_date,city,notes',
        'Valid Traveler,+8801766554433,valid@example.com,individual,P12345678,2030-05-01,Dhaka,VIP',
        ',+8801700000001,bad-email,individual,,,Dhaka,Missing name & bad email',
        'Duplicate Phone,+8801711223344,dup@example.com,individual,,,Dhaka,Already exists',
    ]));

    $service = app(ImportCenterService::class);

    // Dry-run validates without writing
    $dryJob = $service->processFile('customers', $csvPath, 'test-customers-import.csv', true);
    expect($dryJob->total_rows)->toBe(3);
    expect($dryJob->imported_rows)->toBe(1);
    expect($dryJob->failed_rows)->toBe(2);
    expect($dryJob->status)->toBe('dry_run_errors');
    expect(Customer::where('phone', '+8801766554433')->exists())->toBeFalse();

    // Live import writes valid row and logs row errors
    $liveJob = $service->processFile('customers', $csvPath, 'test-customers-import.csv', false);
    expect($liveJob->imported_rows)->toBe(1);
    expect($liveJob->failed_rows)->toBe(2);
    expect(Customer::where('phone', '+8801766554433')->exists())->toBeTrue();

    // Supplier opening balance CSV import
    $supCsv = storage_path('app/private/test-suppliers-import.csv');
    file_put_contents($supCsv, "supplier_code,name,type,phone,country,currency,opening_balance\nSUP-IMP-01,Mecca Grand Transport,transport,+966550000111,Saudi Arabia,BDT,45000\n");
    $supJob = $service->processFile('supplier_balances', $supCsv, 'test-suppliers-import.csv', false);
    expect($supJob->imported_rows)->toBe(1);
    expect((string) Supplier::where('supplier_code', 'SUP-IMP-01')->firstOrFail()->opening_balance)->toBe('45000.00');

    @unlink($csvPath);
    @unlink($supCsv);
});

it('downloads import templates, creates backups, and restricts backup downloads to authorized roles', function () {
    $admin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $sales = User::where('email', 'sales@safaralbarakah.com')->firstOrFail();

    $this->actingAs($admin)->get(route('imports.template', 'customers'))->assertOk();
    $this->actingAs($sales)->get(route('imports.template', 'customers'))->assertForbidden();

    $backupService = app(BackupService::class);
    $file = $backupService->createBackup();

    $this->actingAs($sales)->get(route('backups.download', $file))->assertForbidden();
    $this->actingAs($admin)->get(route('backups.download', $file))->assertOk();

    $backupService->deleteBackup($file);
});

it('enforces page-level RBAC matrix across all 12 agency roles', function () {
    $superAdmin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $owner = User::where('email', 'owner@safaralbarakah.com')->firstOrFail();
    $accountant = User::where('email', 'accountant@safaralbarakah.com')->firstOrFail();
    $telecaller = User::where('email', 'telecaller@safaralbarakah.com')->firstOrFail();
    $content = User::where('email', 'content@safaralbarakah.com')->firstOrFail();
    $supplier = User::where('email', 'supplier@safaralbarakah.com')->firstOrFail();

    $this->actingAs($superAdmin);
    expect(ManageSettings::canAccess())->toBeTrue();
    expect(BackupManagerPage::canAccess())->toBeTrue();
    expect(FinancialReportsCenter::canAccess())->toBeTrue();

    $this->actingAs($owner);
    expect(FinancialReportsCenter::canAccess())->toBeTrue();
    expect($owner->can('settings.edit'))->toBeFalse();

    $this->actingAs($accountant);
    expect(FinancialReportsCenter::canAccess())->toBeTrue();
    expect($accountant->can('cms.view'))->toBeFalse();

    $this->actingAs($telecaller);
    expect(FinancialReportsCenter::canAccess())->toBeFalse();
    expect(ManageSettings::canAccess())->toBeFalse();

    $this->actingAs($content);
    expect(FinancialReportsCenter::canAccess())->toBeFalse();
    expect($content->can('cms.edit'))->toBeTrue();

    $this->actingAs($supplier);
    expect(SupplierStatementPage::canAccess())->toBeTrue();
    expect(FinancialReportsCenter::canAccess())->toBeFalse();
});

it('applies security headers to public web responses', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
