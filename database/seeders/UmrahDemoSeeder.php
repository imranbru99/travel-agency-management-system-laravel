<?php

namespace Database\Seeders;

use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Customers\Models\Customer;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPackage;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Models\UmrahRoom;
use App\Modules\Umrah\Services\UmrahService;
use Illuminate\Database\Seeder;

class UmrahDemoSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'slug' => '5-star-royal-clock-tower-umrah-14-days',
                'name' => '14-Day 5-Star Royal Haram-View Umrah',
                'name_bn' => '১৪ দিনের ৫-স্টার রয়্যাল হারাম-ভিউ উমরাহ প্যাকেজ',
                'season' => 'Ramadan & Shawwal 2027',
                'duration_days' => 14,
                'makkah_nights' => 7,
                'madinah_nights' => 6,
                'makkah_hotel' => 'Swissôtel Al Maqam Makkah (Clock Tower)',
                'makkah_hotel_distance' => '0m — Direct Haram Courtyard Access',
                'makkah_hotel_stars' => 5,
                'madinah_hotel' => 'Pullman Zamzam Madinah',
                'madinah_hotel_distance' => '120m from Masjid An-Nabawi Gate',
                'madinah_hotel_stars' => 5,
                'flight_info' => 'Direct Saudia / Biman Dhaka–Jeddah–Madinah (Arranged via Partner Airline Portal)',
                'transport_info' => 'Private AC VIP Coaster + Haramain High-Speed Train (Makkah to Madinah)',
                'ziyarat_info' => 'Guided Ziyarat in Makkah (Jabal Al-Noor, Mina, Arafat, Muzdalifah) & Madinah (Quba, Uhud, Qiblatain)',
                'meal_plan' => 'Daily International Buffet Breakfast & Bengali/Arabian Dinner',
                'inclusions' => ['Umrah Visa & Saudi Health Insurance', '5-Star Hotels in Makkah & Madinah', 'Haramain High-Speed Train Ticket', 'Guided Historical Ziyarat with Islamic Scholar', 'Ihram, Pilgrim Bag & Zamzam 5L'],
                'exclusions' => ['Personal Laundry & Phone Calls', 'Extra Baggage Beyond Airline Allowance'],
                'itinerary' => [
                    ['day' => 'Day 1', 'title' => 'Dhaka to Jeddah & Makkah Check-in', 'desc' => 'Arrive Jeddah, private transfer to Clock Tower hotel, perform Umrah with Muallim.'],
                    ['day' => 'Day 2–7', 'title' => 'Ibadah & Makkah Ziyarat', 'desc' => 'Daily prayers at Masjid al-Haram, guided Makkah Ziyarat & spiritual lectures.'],
                    ['day' => 'Day 8–13', 'title' => 'Haramain Train to Madinah', 'desc' => 'Travel via High-Speed Train to Madinah, Rawdah permit support & Madinah Ziyarat.'],
                    ['day' => 'Day 14', 'title' => 'Return to Dhaka', 'desc' => 'Transfer to Madinah Airport for return flight to Dhaka.'],
                ],
                'faqs' => [
                    ['q' => 'Are Rawdah permits arranged?', 'a' => 'Yes, our Madinah ground team assists every pilgrim with Nusuk Rawdah booking.'],
                    ['q' => 'Can we pay in installments?', 'a' => 'Yes, 30% booking advance, 40% upon visa confirmation, and 30% 10 days before departure.'],
                ],
                'price_quad' => 185000,
                'price_triple' => 198000,
                'price_double' => 215000,
                'price_single' => 285000,
                'price_child' => 155000,
                'price_infant' => 45000,
                'sar_cost_reference' => 4800,
                'cost_per_pax' => 160000,
                'seat_quota' => 40,
                'cutoff_date' => now()->addDays(30)->toDateString(),
                'cover_image' => '/images/demo/umrah-makkah.svg',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'slug' => 'comfort-4-star-family-umrah-12-days',
                'name' => '12-Day 4-Star Family Comfort Umrah',
                'name_bn' => '১২ দিনের ৪-স্টার ফ্যামিলি কমফোর্ট উমরাহ',
                'season' => 'Winter 2026–2027',
                'duration_days' => 12,
                'makkah_nights' => 6,
                'madinah_nights' => 5,
                'makkah_hotel' => 'Voco Makkah (IHG)',
                'makkah_hotel_distance' => '550m (24/7 Free Shuttle to Haram)',
                'makkah_hotel_stars' => 4,
                'madinah_hotel' => 'Saja Al Madinah Hotel',
                'madinah_hotel_distance' => '250m from Masjid An-Nabawi',
                'madinah_hotel_stars' => 4,
                'flight_info' => 'Direct / 1-Stop Return Flight Dhaka–Jeddah–Dhaka',
                'transport_info' => 'Luxury AC Bus Intercity & Airport Transfers',
                'ziyarat_info' => 'Full Makkah & Madinah Ziyarat with Experienced Bangladeshi Guide',
                'meal_plan' => 'Daily Breakfast & Authentic Bangladeshi Lunch/Dinner',
                'inclusions' => ['Umrah E-Visa & Insurance', '4-Star Hotel Accommodation', 'Daily Bangladeshi Meals', 'Makkah & Madinah Guided Ziyarat', 'Complimentary Umrah Kit'],
                'exclusions' => ['Room Service', 'Optional Taif Day Trip'],
                'itinerary' => [
                    ['day' => 'Day 1–6', 'title' => 'Makkah Al-Mukarramah', 'desc' => 'Umrah performance, Tawaf, and guided Ziyarat.'],
                    ['day' => 'Day 7–12', 'title' => 'Madinah Al-Munawwarah & Return', 'desc' => 'Stay near Masjid An-Nabawi, Ziyarat, and return to Dhaka.'],
                ],
                'faqs' => [['q' => 'Is Bangladeshi food available?', 'a' => 'Yes, freshly cooked Bangladeshi meals are included twice daily.']],
                'price_quad' => 148000,
                'price_triple' => 158000,
                'price_double' => 172000,
                'price_single' => 225000,
                'price_child' => 128000,
                'price_infant' => 40000,
                'sar_cost_reference' => 3600,
                'cost_per_pax' => 126000,
                'seat_quota' => 45,
                'cutoff_date' => now()->addDays(20)->toDateString(),
                'cover_image' => '/images/demo/umrah-madinah.svg',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'slug' => 'economy-value-umrah-10-days',
                'name' => '10-Day Economy Value Group Umrah',
                'name_bn' => '১০ দিনের ইকোনমি ভ্যালু গ্রুপ উমরাহ',
                'season' => 'Monthly Departures',
                'duration_days' => 10,
                'makkah_nights' => 5,
                'madinah_nights' => 4,
                'makkah_hotel' => 'Al Kiswah Towers Hotel',
                'makkah_hotel_distance' => '850m (Shuttle Included)',
                'makkah_hotel_stars' => 3,
                'madinah_hotel' => 'Emaar Taiba Hotel',
                'madinah_hotel_distance' => '350m from Haram',
                'madinah_hotel_stars' => 3,
                'flight_info' => 'Economy Class Return Ticket (Manual Booking)',
                'transport_info' => 'AC Group Coach Transfers',
                'ziyarat_info' => 'Makkah & Madinah Ziyarat Included',
                'meal_plan' => 'Bangladeshi Buffet Meals (Optional Upgrade)',
                'inclusions' => ['Umrah Visa', '3-Star Clean Hotels', 'Group Guide from Dhaka', 'Ziyarat Tours'],
                'exclusions' => ['Personal Expenses'],
                'itinerary' => [],
                'faqs' => [],
                'price_quad' => 125000,
                'price_triple' => 132000,
                'price_double' => 145000,
                'price_single' => 185000,
                'price_child' => 110000,
                'price_infant' => 35000,
                'sar_cost_reference' => 2950,
                'cost_per_pax' => 108000,
                'seat_quota' => 50,
                'cutoff_date' => now()->addDays(15)->toDateString(),
                'cover_image' => '/images/demo/umrah-economy.svg',
                'status' => 'published',
                'is_featured' => false,
            ],
        ];

        $pkgMap = [];
        foreach ($packages as $pkgData) {
            $pkgMap[$pkgData['slug']] = UmrahPackage::query()->updateOrCreate(
                ['slug' => $pkgData['slug']],
                $pkgData
            );
        }

        $supplier = Supplier::query()->where('supplier_code', 'SUP-HARAMAIN')->first();
        $royalPkg = $pkgMap['5-star-royal-clock-tower-umrah-14-days'];
        $familyPkg = $pkgMap['comfort-4-star-family-umrah-12-days'];

        $group1 = UmrahGroup::query()->updateOrCreate(
            ['group_code' => 'UMG-202701-ROYAL'],
            [
                'umrah_package_id' => $royalPkg->id,
                'name' => 'January Royal Haram-View Batch #01',
                'departure_date' => now()->addDays(28)->toDateString(),
                'return_date' => now()->addDays(42)->toDateString(),
                'guide_name' => 'Hafez Maulana Abdullah Al-Mamun',
                'guide_phone' => '+8801711000006',
                'seat_count' => 40,
                'visa_batch_status' => 'partially_issued',
                'flight_pnr_text' => 'SV-803 DAC-JED / SV-804 MED-DAC (PNR: X9K2LP)',
                'makkah_hotel_confirmation' => 'SWISS-MKH-88412',
                'madinah_hotel_confirmation' => 'PULL-MED-77319',
                'supplier_id' => $supplier?->id,
                'status' => 'open',
            ]
        );

        UmrahGroup::query()->updateOrCreate(
            ['group_code' => 'UMG-202702-FAMILY'],
            [
                'umrah_package_id' => $familyPkg->id,
                'name' => 'February Family Comfort Batch #02',
                'departure_date' => now()->addDays(55)->toDateString(),
                'return_date' => now()->addDays(67)->toDateString(),
                'guide_name' => 'Mufti Tareq Mahmud',
                'guide_phone' => '+8801711000099',
                'seat_count' => 45,
                'visa_batch_status' => 'pending',
                'supplier_id' => $supplier?->id,
                'status' => 'open',
            ]
        );

        if ($group1->rooms()->count() === 0) {
            $mkFamily = UmrahRoom::query()->create(['umrah_group_id' => $group1->id, 'city' => 'makkah', 'room_number' => '1402', 'sharing_type' => 'double', 'capacity' => 2, 'gender_rule' => 'family', 'hotel_name' => $royalPkg->makkah_hotel]);
            UmrahRoom::query()->create(['umrah_group_id' => $group1->id, 'city' => 'makkah', 'room_number' => '1405', 'sharing_type' => 'quad', 'capacity' => 4, 'gender_rule' => 'male', 'hotel_name' => $royalPkg->makkah_hotel]);
            UmrahRoom::query()->create(['umrah_group_id' => $group1->id, 'city' => 'makkah', 'room_number' => '1406', 'sharing_type' => 'quad', 'capacity' => 4, 'gender_rule' => 'female', 'hotel_name' => $royalPkg->makkah_hotel]);
            $mdFamily = UmrahRoom::query()->create(['umrah_group_id' => $group1->id, 'city' => 'madinah', 'room_number' => '704', 'sharing_type' => 'double', 'capacity' => 2, 'gender_rule' => 'family', 'hotel_name' => $royalPkg->madinah_hotel]);

            $kamal = Customer::query()->where('customer_code', 'CUST-2026-0001')->first();
            $nasreen = Customer::query()->where('customer_code', 'CUST-2026-0002')->first();
            $bank = BankAccount::query()->where('type', 'bank')->first();
            $umrahService = app(UmrahService::class);

            if ($kamal !== null) {
                $p1 = UmrahPassenger::query()->create([
                    'passenger_code' => 'UM-202612-0001',
                    'umrah_group_id' => $group1->id,
                    'customer_id' => $kamal->id,
                    'sharing_type' => 'double',
                    'gender' => 'male',
                    'passport_number' => 'A04819283',
                    'passport_expiry_date' => $kamal->passport_expiry_date,
                    'visa_status' => 'issued',
                    'ticket_status' => 'issued',
                    'kit_issued' => true,
                    'doc_passport_collected' => true,
                    'doc_photos_collected' => true,
                    'doc_vaccine_collected' => true,
                    'doc_visa_copy' => true,
                    'doc_ticket_copy' => true,
                    'status' => 'confirmed',
                ]);
                $umrahService->enrollPassenger($p1);
                $umrahService->assignRoom($p1, $mkFamily);
                $umrahService->assignRoom($p1, $mdFamily);
                $firstInst = $p1->installments()->first();
                if ($firstInst !== null && $bank !== null) {
                    $umrahService->collectInstallment($firstInst, (string) $firstInst->amount, $bank->id, 'bank', 'CBL-UMR-101');
                }
            }

            if ($nasreen !== null) {
                $p2 = UmrahPassenger::query()->create([
                    'passenger_code' => 'UM-202612-0002',
                    'umrah_group_id' => $group1->id,
                    'customer_id' => $nasreen->id,
                    'sharing_type' => 'double',
                    'gender' => 'female',
                    'mahram_name' => 'Dr. Kamal Uddin Ahmed',
                    'mahram_relationship' => 'Husband',
                    'passport_number' => 'A04819284',
                    'passport_expiry_date' => $nasreen->passport_expiry_date,
                    'visa_status' => 'submitted',
                    'ticket_status' => 'pending',
                    'doc_passport_collected' => true,
                    'doc_photos_collected' => true,
                    'doc_vaccine_collected' => true,
                    'status' => 'registered',
                ]);
                $umrahService->enrollPassenger($p2);
                $umrahService->assignRoom($p2, $mkFamily);
                $umrahService->assignRoom($p2, $mdFamily);
            }
        }
    }
}
