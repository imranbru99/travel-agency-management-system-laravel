<?php

use App\Filament\Resources\TicketSaleResource;
use App\Models\User;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Tickets\Models\TicketSale;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('calculates hotel nights and profit, syncs supplier payable, and renders hotel voucher PDF', function () {
    $booking = HotelBooking::where('booking_code', 'HB-202612-0001')->firstOrFail();

    expect($booking->nights)->toBe(4);
    expect((string) $booking->profit_amount)->toBe('14000.00');
    expect($booking->status)->toBe('voucher_issued');
    expect($booking->voucher)->not->toBeNull();
    expect($booking->invoice_id)->not->toBeNull();
    expect($booking->supplier_bill_id)->not->toBeNull();
    expect((string) $booking->supplierBill->amount)->toBe('82000.00');

    $exec = User::where('email', 'packages@safaralbarakah.com')->firstOrFail();
    $this->actingAs($exec)
        ->get(route('hotels.voucher.pdf', $booking->voucher))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->get(route('hotels.voucher.public', $booking->voucher->share_token))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('records optional manual ticket sales entry and respects feature flag toggle', function () {
    $sale = TicketSale::where('entry_code', 'TK-202612-0001')->firstOrFail();
    expect((string) $sale->profit_amount)->toBe('3500.00');
    expect($sale->invoice_id)->not->toBeNull();
    expect($sale->supplier_bill_id)->not->toBeNull();

    $admin = User::where('email', 'admin@safaralbarakah.com')->firstOrFail();
    $this->actingAs($admin);

    expect(TicketSaleResource::canViewAny())->toBeTrue();

    app(SettingsService::class)->set('enable_ticket_sales_entry', false, 'features', 'boolean');
    expect(TicketSaleResource::canViewAny())->toBeFalse();
});
