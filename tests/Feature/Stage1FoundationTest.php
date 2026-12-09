<?php

use App\Models\User;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Support\Money;
use App\Modules\System\Support\SensitiveHash;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('seeds all 12 roles and demo users with proper panel access rules', function () {
    $panel = Filament::getPanel('admin');

    expect(Role::count())->toBe(12);

    $superAdmin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $owner = User::where('email', 'owner@safaralbarakah.com')->firstOrFail();
    $accountant = User::where('email', 'accountant@safaralbarakah.com')->firstOrFail();
    $telecaller = User::where('email', 'telecaller@safaralbarakah.com')->firstOrFail();
    $contentManager = User::where('email', 'content@safaralbarakah.com')->firstOrFail();
    $customer = User::where('email', 'customer@safaralbarakah.com')->firstOrFail();
    $supplier = User::where('email', 'supplier@safaralbarakah.com')->firstOrFail();

    expect($superAdmin->canAccessPanel($panel))->toBeTrue();
    expect($owner->canAccessPanel($panel))->toBeTrue();
    expect($customer->canAccessPanel($panel))->toBeFalse();
    expect($supplier->canAccessPanel($panel))->toBeTrue();

    // Owner cannot edit system settings
    expect($owner->can('reports.view'))->toBeTrue();
    expect($owner->can('approvals.approve'))->toBeTrue();
    expect($owner->can('settings.edit'))->toBeFalse();

    // Accountant has no access to CMS
    expect($accountant->can('invoices.create'))->toBeTrue();
    expect($accountant->can('cms.view'))->toBeFalse();

    // Telecaller has zero money access
    expect($telecaller->can('leads.create'))->toBeTrue();
    expect($telecaller->can('invoices.view'))->toBeFalse();
    expect($telecaller->can('receipts.create'))->toBeFalse();

    // Content manager has CMS access but not finance
    expect($contentManager->can('cms.edit'))->toBeTrue();
    expect($contentManager->can('blog.create'))->toBeTrue();
    expect($contentManager->can('invoices.view'))->toBeFalse();
});

it('caches settings and toggles supplier panel login', function () {
    $settings = app(SettingsService::class);
    $panel = Filament::getPanel('admin');
    $supplier = User::where('email', 'supplier@safaralbarakah.com')->firstOrFail();

    expect($settings->companyName('en'))->toBe('Safar Al-Barakah Travels & Tours');
    expect($settings->companyName('bn'))->toBe('সফর আল-বারাকাহ ট্রাভেলস অ্যান্ড ট্যুরস');

    $settings->set('enable_supplier_login', false, 'features', 'boolean');
    expect($supplier->canAccessPanel($panel))->toBeFalse();
});

it('switches locale between English and Bangla', function () {
    $response = $this->get(route('locale.switch', 'bn'));
    $response->assertRedirect();
    expect(session('locale'))->toBe('bn');
});

it('performs decimal-safe money calculations and deterministic PII hashing', function () {
    expect(Money::add('12500.50', '499.75'))->toBe('13000.25');
    expect(Money::sub('13000.25', '3000.25'))->toBe('10000.00');
    expect(Money::mul('1000', '32.50'))->toBe('32500.00');
    expect(Money::format('12500.50', 'BDT'))->toBe('৳12,500.50');

    $hash1 = SensitiveHash::make('A0123 4567');
    $hash2 = SensitiveHash::make('a01234567');
    expect($hash1)->toBe($hash2);
    expect(SensitiveHash::lastDigits('A01234567', 4))->toBe('4567');
});
