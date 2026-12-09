<?php

namespace Database\Seeders;

use App\Modules\Customers\Models\Customer;
use App\Modules\Hotels\Models\Hotel;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Hotels\Services\HotelBookingService;
use App\Modules\Settings\Models\Airline;
use App\Modules\Settings\Models\Country;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Tickets\Models\TicketSale;
use App\Modules\Tickets\Services\TicketSaleService;
use Illuminate\Database\Seeder;

class HotelAndTicketDemoSeeder extends Seeder
{
    public function run(): void
    {
        $bedsbank = Supplier::query()->where('supplier_code', 'SUP-BEDSBANK')->first();
        $haramain = Supplier::query()->where('supplier_code', 'SUP-HARAMAIN')->first();
        $airPortal = Supplier::query()->where('supplier_code', 'SUP-AIRPORTAL')->first();

        $hotels = [
            ['swissotel-al-maqam-makkah', 'Swissôtel Al Maqam Makkah', 'SA', 'Makkah', 5, 'Abraj Al Bait Complex, Makkah', $haramain?->id, '/images/demo/hotel-makkah.svg', true],
            ['jw-marriott-marquis-dubai', 'JW Marriott Marquis Hotel Dubai', 'AE', 'Dubai', 5, 'Sheikh Zayed Road, Business Bay, Dubai', $bedsbank?->id, '/images/demo/hotel-dubai.svg', true],
            ['amari-watergate-bangkok', 'Amari Watergate Bangkok', 'TH', 'Bangkok', 5, '847 Petchburi Road, Pratunam, Bangkok', $bedsbank?->id, '/images/demo/hotel-bangkok.svg', true],
            ['marina-bay-sands-singapore', 'Marina Bay Sands Singapore', 'SG', 'Singapore', 5, '10 Bayfront Avenue, Singapore', $bedsbank?->id, '/images/demo/hotel-singapore.svg', true],
            ['sayeman-beach-resort-coxsbazar', 'Sayeman Beach Resort', 'BD', 'Cox\'s Bazar', 5, 'Marine Drive Road, Kolatoli, Cox\'s Bazar', null, '/images/demo/tour-coxsbazar.svg', true],
        ];

        $hotelMap = [];
        foreach ($hotels as [$slug, $name, $countryCode, $city, $stars, $addr, $supId, $img, $featured]) {
            $country = Country::query()->where('code', $countryCode)->first();
            if ($country === null) {
                continue;
            }
            $hotelMap[$slug] = Hotel::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'country_id' => $country->id,
                    'city_name' => $city,
                    'star_rating' => $stars,
                    'address' => $addr,
                    'default_supplier_id' => $supId,
                    'cover_image' => $img,
                    'amenities' => ['Free Wi-Fi', 'Buffet Breakfast', 'Airport Transfer', '24/7 Concierge'],
                    'contract_rates' => [
                        ['season' => 'Regular', 'room_type' => 'Deluxe Double', 'buying_rate' => 18500, 'selling_rate' => 22000],
                        ['season' => 'Peak', 'room_type' => 'Executive Suite', 'buying_rate' => 31000, 'selling_rate' => 36500],
                    ],
                    'is_featured' => $featured,
                    'is_active' => true,
                ]
            );
        }

        if (HotelBooking::query()->count() === 0) {
            $corp = Customer::query()->where('customer_code', 'CUST-2026-0003')->first();
            $dubaiHotel = $hotelMap['jw-marriott-marquis-dubai'] ?? null;

            if ($corp !== null && $dubaiHotel !== null) {
                $booking = HotelBooking::query()->create([
                    'booking_code' => 'HB-202612-0001',
                    'customer_id' => $corp->id,
                    'hotel_id' => $dubaiHotel->id,
                    'supplier_id' => $bedsbank?->id,
                    'room_type' => 'Deluxe King Skyline View',
                    'rooms_count' => 1,
                    'meal_plan' => 'BB',
                    'check_in' => now()->addDay()->toDateString(),
                    'check_out' => now()->addDays(5)->toDateString(),
                    'adults_count' => 2,
                    'supplier_confirmation_no' => 'DXB-JWM-883920',
                    'currency' => 'BDT',
                    'buying_price' => '82000.00',
                    'selling_price' => '96000.00',
                    'status' => 'confirmed',
                ]);

                app(HotelBookingService::class)->issueVoucherAndSyncFinance($booking);
            }
        }

        if (TicketSale::query()->count() === 0) {
            $kamal = Customer::query()->where('customer_code', 'CUST-2026-0001')->first();
            $ek = Airline::query()->where('iata_code', 'EK')->first();
            if ($kamal !== null) {
                $sale = TicketSale::query()->create([
                    'entry_code' => 'TK-202612-0001',
                    'customer_id' => $kamal->id,
                    'airline_id' => $ek?->id,
                    'airline_name' => 'Emirates',
                    'route' => 'DAC-DXB-DAC',
                    'travel_date' => now()->addDays(15)->toDateString(),
                    'pnr_text' => 'EK9Q2M',
                    'ticket_number_text' => '176-2948102938',
                    'passenger_names' => 'DR. KAMAL UDDIN AHMED',
                    'supplier_id' => $airPortal?->id,
                    'cost_price' => '68500.00',
                    'sale_price' => '72000.00',
                    'payment_status' => 'unpaid',
                ]);
                app(TicketSaleService::class)->postToAccounts($sale);
            }
        }
    }
}
