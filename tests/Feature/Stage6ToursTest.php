<?php

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\Packages\Models\TourDeparture;
use App\Modules\Packages\Models\TourPackage;
use App\Modules\Packages\Services\TourService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('confirms tour bookings with profit calculation, seat control, invoice generation, and PDF voucher', function () {
    $booking = TourBooking::where('booking_code', 'TP-202612-0001')->firstOrFail();
    // 172000 - 2000 = 170000; cost = 115000+18000+12000 = 145000; profit = 25000
    expect((string) $booking->total_amount)->toBe('170000.00');
    expect((string) $booking->total_cost)->toBe('145000.00');
    expect((string) $booking->profit_amount)->toBe('25000.00');
    expect($booking->invoice_id)->not->toBeNull();
    expect($booking->departure->booked_seats)->toBe(6);

    $exec = User::where('email', 'packages@safaralbarakah.com')->firstOrFail();
    $this->actingAs($exec)
        ->get(route('tours.booking.voucher', $booking))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('prevents overbooking beyond available tour departure seats', function () {
    $pkg = TourPackage::where('slug', 'bangkok-phuket-emerald-explorer-5d')->firstOrFail();
    $dep = TourDeparture::create([
        'tour_package_id' => $pkg->id,
        'departure_date' => now()->addDays(60)->toDateString(),
        'total_seats' => 2,
        'booked_seats' => 1,
        'status' => 'open',
    ]);
    $customer = Customer::where('customer_code', 'CUST-2026-0001')->firstOrFail();

    $booking = TourBooking::create([
        'tour_package_id' => $pkg->id,
        'tour_departure_id' => $dep->id,
        'customer_id' => $customer->id,
        'travel_date' => $dep->departure_date->toDateString(),
        'adults_count' => 3,
        'children_count' => 0,
        'status' => 'pending_confirmation',
    ]);

    expect(fn () => app(TourService::class)->calculateAndConfirm($booking))
        ->toThrow(InvalidArgumentException::class);
});
