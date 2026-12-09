<?php

use App\Models\User;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Customers\Models\Customer;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPackage;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Models\UmrahRoom;
use App\Modules\Umrah\Services\UmrahService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('enrolls an Umrah passenger, generates invoice & 3 installments, and reconciles installment payments', function () {
    $group = UmrahGroup::where('group_code', 'UMG-202701-ROYAL')->firstOrFail();
    $customer = Customer::where('customer_code', 'CUST-2026-0004')->firstOrFail();
    $bank = BankAccount::where('type', 'bank')->firstOrFail();
    $service = app(UmrahService::class);

    $pax = UmrahPassenger::create([
        'umrah_group_id' => $group->id,
        'customer_id' => $customer->id,
        'sharing_type' => 'quad',
        'gender' => 'female',
        'doc_passport_collected' => true,
        'doc_photos_collected' => true,
    ]);

    $service->enrollPassenger($pax);
    $pax->refresh();

    expect((string) $pax->net_price)->toBe('185000.00');
    expect($pax->doc_completion_percent)->toBe(40);
    expect($pax->invoice_id)->not->toBeNull();
    expect($pax->installments()->count())->toBe(3);

    $first = $pax->installments()->firstOrFail();
    $receipt = $service->collectInstallment($first, '55500.00', $bank->id, 'bank', 'TEST-TRX-1');

    expect($first->refresh()->status)->toBe('paid');
    expect((string) $pax->refresh()->paid_amount)->toBe('55500.00');
    expect((string) $pax->due_amount)->toBe('129500.00');
    expect((string) $pax->invoice->refresh()->paid_amount)->toBe('55500.00');
    expect($receipt->receipt_number)->not->toBeEmpty();
});

it('enforces room gender rules and room capacity in Umrah rooming assignments', function () {
    $group = UmrahGroup::where('group_code', 'UMG-202701-ROYAL')->firstOrFail();
    $maleRoom = UmrahRoom::where('umrah_group_id', $group->id)->where('gender_rule', 'male')->firstOrFail();
    $femaleRoom = UmrahRoom::where('umrah_group_id', $group->id)->where('gender_rule', 'female')->firstOrFail();
    $fullFamilyRoom = UmrahRoom::where('umrah_group_id', $group->id)->where('room_number', '1402')->firstOrFail();

    $femalePax = UmrahPassenger::where('passenger_code', 'UM-202612-0002')->firstOrFail();
    $malePax = UmrahPassenger::where('passenger_code', 'UM-202612-0001')->firstOrFail();
    $service = app(UmrahService::class);

    // Female cannot be assigned to Male-only room
    expect(fn () => $service->assignRoom($femalePax, $maleRoom))->toThrow(InvalidArgumentException::class);

    // Male cannot be assigned to Female-only room
    expect(fn () => $service->assignRoom($malePax, $femaleRoom))->toThrow(InvalidArgumentException::class);

    // Full room rejects 3rd passenger
    $extraCustomer = Customer::where('customer_code', 'CUST-2026-0003')->firstOrFail();
    $extraPax = UmrahPassenger::create([
        'umrah_group_id' => $group->id,
        'customer_id' => $extraCustomer->id,
        'sharing_type' => 'double',
        'gender' => 'male',
    ]);
    expect(fn () => $service->assignRoom($extraPax, $fullFamilyRoom))->toThrow(InvalidArgumentException::class);
});

it('renders Umrah manifest PDF, rooming PDF/CSV, pilgrim QR ID card PDF, and package brochure PDF', function () {
    $umrahOfficer = User::where('email', 'umrah@safaralbarakah.com')->firstOrFail();
    $group = UmrahGroup::where('group_code', 'UMG-202701-ROYAL')->firstOrFail();
    $pax = UmrahPassenger::where('passenger_code', 'UM-202612-0001')->firstOrFail();
    $pkg = UmrahPackage::firstOrFail();

    $this->get(route('umrah.brochure', $pkg))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($umrahOfficer);
    $this->get(route('umrah.group.manifest', $group))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('umrah.group.rooming.pdf', $group))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('umrah.group.rooming.csv', $group))->assertOk();
    $this->get(route('umrah.passenger.id-card', $pax))->assertOk()->assertHeader('content-type', 'application/pdf');
});
