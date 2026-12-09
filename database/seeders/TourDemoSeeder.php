<?php

namespace Database\Seeders;

use App\Modules\Customers\Models\Customer;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\Packages\Models\TourDeparture;
use App\Modules\Packages\Models\TourItineraryDay;
use App\Modules\Packages\Models\TourPackage;
use App\Modules\Packages\Services\TourService;
use App\Modules\Settings\Models\Country;
use App\Modules\Suppliers\Models\Supplier;
use Illuminate\Database\Seeder;

class TourDemoSeeder extends Seeder
{
    public function run(): void
    {
        $tours = [
            [
                'slug' => 'maldives-overwater-honeymoon-escape-4d',
                'title' => 'Maldives Overwater Villa & Resort Escape',
                'title_bn' => 'মালদ্বীপ ওভারওয়াটার ভিলা হানিমুন ট্যুর',
                'country_code' => 'MV',
                'destination_text' => 'Male & South Male Atoll, Maldives',
                'category' => 'honeymoon',
                'duration_days' => 4,
                'duration_nights' => 3,
                'summary' => 'All-inclusive beach & water villa honeymoon with speedboat transfers, snorkeling, and sunset dolphin cruise.',
                'summary_bn' => 'স্পিডবোট ট্রান্সফার, স্নোরকেলিং এবং সানসেট ডলফিন ক্রুজসহ মালদ্বীপের প্রিমিয়াম রিসোর্ট প্যাকেজ।',
                'price_per_person' => 89000,
                'price_couple' => 172000,
                'price_group_slab' => 82000,
                'price_child' => 54000,
                'cost_per_person' => 72000,
                'inclusions' => ['3 Nights 4-Star/5-Star Island Resort', 'Return Speedboat Transfer from Male Airport', 'Daily Breakfast & Candlelight Dinner', 'Sunset Dolphin Cruise & Snorkeling Gear'],
                'exclusions' => ['International Airfare (Booked Separately)', 'Personal Watersports'],
                'cover_image' => '/images/demo/tour-maldives.svg',
                'is_featured' => true,
                'days' => [
                    [1, 'Arrive Male & Speedboat to Island Resort', 'Welcome drink, beachfront check-in, sunset leisure.', 'Dinner', 'Adaaran Prestige Vadoo'],
                    [2, 'Lagoon Snorkeling & Sandbank Picnic', 'Guided reef snorkeling and crystal turquoise sandbank excursion.', 'Breakfast, Lunch, Dinner', 'Adaaran Prestige Vadoo'],
                    [3, 'Sunset Dolphin Cruise & Romantic Dinner', 'Spa leisure and private beach dinner under the stars.', 'Breakfast, Dinner', 'Adaaran Prestige Vadoo'],
                    [4, 'Departure Transfer to Male Airport', 'Morning leisure & speedboat back to Velana Airport.', 'Breakfast', null],
                ],
            ],
            [
                'slug' => 'bangkok-phuket-emerald-explorer-5d',
                'title' => 'Bangkok & Phuket Island Explorer',
                'title_bn' => 'ব্যাংকক ও ফুকেট দ্বীপ এক্সপ্লোরার ট্যুর',
                'country_code' => 'TH',
                'destination_text' => 'Bangkok & Phuket, Thailand',
                'category' => 'international',
                'duration_days' => 5,
                'duration_nights' => 4,
                'summary' => 'Phi Phi Island speedboat tour, Chao Phraya dinner cruise, and curated 4-star stays in Bangkok & Patong.',
                'summary_bn' => 'ফি ফি আইল্যান্ড স্পিডবোট ট্যুর, চাও ফ্রায়া ডিনার ক্রুজ এবং ৪-স্টার হোটেলসহ থাইল্যান্ড ভ্রমণ।',
                'price_per_person' => 54000,
                'price_couple' => 104000,
                'price_group_slab' => 48000,
                'price_child' => 38000,
                'cost_per_person' => 42000,
                'inclusions' => ['4 Nights 4-Star Hotels with Breakfast', 'Phi Phi Island Full-Day Speedboat Tour', 'Chao Phraya Princess Dinner Cruise', 'Private Airport Transfers'],
                'exclusions' => ['Thailand Visa Fee', 'Air Ticket'],
                'cover_image' => '/images/demo/tour-thailand.svg',
                'is_featured' => true,
                'days' => [
                    [1, 'Arrive Phuket & Patong Evening', 'Airport pick-up, hotel check-in, Bangla Road & beach walk.', 'None', 'Novotel Phuket Patong'],
                    [2, 'Phi Phi Island & Maya Bay Speedboat Tour', 'Full-day speedboat excursion with Halal buffet lunch.', 'Breakfast, Lunch', 'Novotel Phuket Patong'],
                    [3, 'Phuket City Tour & Fly to Bangkok', 'Old Phuket Town, Big Buddha, evening arrival in Bangkok.', 'Breakfast', 'Amari Watergate Bangkok'],
                    [4, 'Bangkok Shopping & Chao Phraya Dinner Cruise', 'MBK/Siam shopping and evening luxury river cruise.', 'Breakfast, Dinner', 'Amari Watergate Bangkok'],
                    [5, 'Departure to Dhaka', 'Transfer to Suvarnabhumi Airport.', 'Breakfast', null],
                ],
            ],
            [
                'slug' => 'istanbul-cappadocia-ottoman-heritage-7d',
                'title' => 'Istanbul & Cappadocia Ottoman Heritage',
                'title_bn' => 'ইস্তানবুল ও কাপাডোকিয়া অটোমান হেরিটেজ ট্যুর',
                'country_code' => 'TR',
                'destination_text' => 'Istanbul & Cappadocia, Turkey',
                'category' => 'international',
                'duration_days' => 7,
                'duration_nights' => 6,
                'summary' => 'Blue Mosque, Hagia Sophia, Bosphorus Yacht Cruise, and Cappadocia cave hotel with hot air balloon views.',
                'summary_bn' => 'ব্লু মস্ক, হাজিয়া সোফিয়া, বসফরাস ক্রুজ এবং কাপাডোকিয়া কেভ হোটেলসহ তুরস্ক ভ্রমণ।',
                'price_per_person' => 145000,
                'price_couple' => 282000,
                'price_group_slab' => 135000,
                'price_child' => 105000,
                'cost_per_person' => 118000,
                'inclusions' => ['6 Nights Boutique & Cave Hotels', 'Bosphorus Sunset Cruise', 'Guided Cappadocia Red & Green Tours', 'Daily Turkish Breakfast'],
                'exclusions' => ['Turkey Sticker Visa', 'Optional Hot Air Balloon Ride'],
                'cover_image' => '/images/demo/tour-turkey.svg',
                'is_featured' => true,
                'days' => [
                    [1, 'Welcome to Istanbul', 'Private airport transfer & Sultanahmet evening stroll.', 'None', 'Sura Hagia Sophia Hotel'],
                    [2, 'Old City Ottoman Landmarks', 'Topkapi Palace, Hagia Sophia, Blue Mosque & Grand Bazaar.', 'Breakfast', 'Sura Hagia Sophia Hotel'],
                    [3, 'Bosphorus Cruise & Fly to Cappadocia', 'Private yacht on Bosphorus, domestic transfer to Kayseri.', 'Breakfast', 'Mithra Cave Hotel'],
                    [4, 'Cappadocia Sunrise Balloons & Goreme', 'Fairy chimneys, Uchisar Castle, pottery workshop.', 'Breakfast, Lunch', 'Mithra Cave Hotel'],
                ],
            ],
            [
                'slug' => 'dubai-abu-dhabi-luxury-5d',
                'title' => 'Dubai & Abu Dhabi Skyline Luxury',
                'title_bn' => 'দুবাই ও আবুধাবি লাক্সারি ট্যুর প্যাকেজ',
                'country_code' => 'AE',
                'destination_text' => 'Dubai & Abu Dhabi, UAE',
                'category' => 'group',
                'duration_days' => 5,
                'duration_nights' => 4,
                'summary' => 'Burj Khalifa 124th floor, Desert Safari BBQ, Marina Dhow Cruise, and Sheikh Zayed Grand Mosque day trip.',
                'summary_bn' => 'বুর্জ খলিফা, ডেজার্ট সাফারি, মেরিনা ধো ক্রুজ এবং শেখ জায়েদ গ্র্যান্ড মসজিদ ভ্রমণ।',
                'price_per_person' => 76000,
                'price_couple' => 148000,
                'price_group_slab' => 69000,
                'price_child' => 55000,
                'cost_per_person' => 61000,
                'inclusions' => ['4 Nights 4-Star Downtown Dubai Hotel', 'Burj Khalifa At The Top Ticket', 'VIP Desert Safari with BBQ Dinner', 'Abu Dhabi Grand Mosque Tour'],
                'exclusions' => ['UAE Tourist Visa', 'Flights'],
                'cover_image' => '/images/demo/tour-dubai.svg',
                'is_featured' => true,
                'days' => [
                    [1, 'Arrive Dubai & Marina Dhow Cruise', 'Transfer from DXB & evening buffet cruise.', 'Dinner', 'Millennium Plaza Downtown'],
                    [2, 'Dubai City Tour & Burj Khalifa', 'Future Museum photo stop, Dubai Mall, Burj Khalifa 124F.', 'Breakfast', 'Millennium Plaza Downtown'],
                    [3, 'Premium Red Dunes Desert Safari', '4x4 dune bashing, camel ride, live BBQ dinner.', 'Breakfast, Dinner', 'Millennium Plaza Downtown'],
                    [4, 'Abu Dhabi Grand Mosque & Yas Island', 'Guided tour of Sheikh Zayed Grand Mosque & Ferrari World stop.', 'Breakfast', 'Millennium Plaza Downtown'],
                ],
            ],
            [
                'slug' => 'coxs-bazar-saint-martin-executive-4d',
                'title' => 'Cox\'s Bazar & Saint Martin Executive Retreat',
                'title_bn' => 'কক্সবাজার ও সেন্ট মার্টিন এক্সিকিউটিভ রিট্রিট',
                'country_code' => 'BD',
                'destination_text' => 'Cox\'s Bazar & Saint Martin\'s Island, Bangladesh',
                'category' => 'domestic',
                'duration_days' => 4,
                'duration_nights' => 3,
                'summary' => 'Ocean-view 5-star resort stay in Cox\'s Bazar, Marine Drive excursion, and coral island cruise to Saint Martin.',
                'summary_bn' => 'কক্সবাজারের ৫-স্টার রিসোর্ট, মেরিন ড্রাইভ এবং সেন্ট মার্টিন প্রবাল দ্বীপ ভ্রমণ।',
                'price_per_person' => 24500,
                'price_couple' => 46500,
                'price_group_slab' => 21000,
                'price_child' => 15000,
                'cost_per_person' => 18500,
                'inclusions' => ['3 Nights 5-Star Ocean View Resort', 'Marine Drive & Himchari Private SUV Tour', 'Saint Martin Cruise Ticket', 'Daily Buffet Breakfast & Seafood BBQ'],
                'exclusions' => ['Dhaka–Cox\'s Bazar Airfare'],
                'cover_image' => '/images/demo/tour-coxsbazar.svg',
                'is_featured' => false,
                'days' => [
                    [1, 'Arrive Cox\'s Bazar & Sunset at Kolatoli', 'Resort check-in & sunset beach walk.', 'Dinner', 'Sayeman Beach Resort'],
                    [2, 'Marine Drive, Inani & Himchari', 'Scenic coastal drive & fresh seafood lunch.', 'Breakfast, Lunch', 'Sayeman Beach Resort'],
                    [3, 'Coral Island Cruise to Saint Martin', 'Day excursion to Bangladesh\'s only coral island.', 'Breakfast, Dinner', 'Sayeman Beach Resort'],
                ],
            ],
        ];

        $pkgMap = [];
        foreach ($tours as $t) {
            $country = Country::query()->where('code', $t['country_code'])->first();
            $days = $t['days'];
            unset($t['country_code'], $t['days']);

            $pkg = TourPackage::query()->updateOrCreate(
                ['slug' => $t['slug']],
                [...$t, 'country_id' => $country?->id, 'status' => 'published']
            );
            $pkgMap[$pkg->slug] = $pkg;

            if ($pkg->itineraryDays()->count() === 0) {
                foreach ($days as [$dayNo, $title, $desc, $meals, $hotel]) {
                    TourItineraryDay::query()->create([
                        'tour_package_id' => $pkg->id,
                        'day_number' => $dayNo,
                        'title' => $title,
                        'description' => $desc,
                        'meals' => $meals,
                        'hotel_name' => $hotel,
                    ]);
                }
            }

            if ($pkg->departures()->count() === 0) {
                TourDeparture::query()->create([
                    'tour_package_id' => $pkg->id,
                    'departure_date' => now()->addDays(21)->toDateString(),
                    'return_date' => now()->addDays(21 + $pkg->duration_days)->toDateString(),
                    'total_seats' => 20,
                    'booked_seats' => 4,
                    'status' => 'open',
                ]);
                TourDeparture::query()->create([
                    'tour_package_id' => $pkg->id,
                    'departure_date' => now()->addDays(45)->toDateString(),
                    'return_date' => now()->addDays(45 + $pkg->duration_days)->toDateString(),
                    'total_seats' => 20,
                    'booked_seats' => 0,
                    'status' => 'open',
                ]);
            }
        }

        if (TourBooking::query()->count() === 0) {
            $farzana = Customer::query()->where('customer_code', 'CUST-2026-0004')->first();
            $dmc = Supplier::query()->where('supplier_code', 'SUP-ASIAN-DMC')->first();
            $maldives = $pkgMap['maldives-overwater-honeymoon-escape-4d'] ?? null;

            if ($farzana !== null && $maldives !== null) {
                $dep = $maldives->departures()->first();
                $booking = TourBooking::query()->create([
                    'booking_code' => 'TP-202612-0001',
                    'tour_package_id' => $maldives->id,
                    'tour_departure_id' => $dep?->id,
                    'customer_id' => $farzana->id,
                    'travel_date' => $dep ? $dep->departure_date->toDateString() : now()->addDays(21)->toDateString(),
                    'adults_count' => 2,
                    'children_count' => 0,
                    'base_amount' => 172000,
                    'discount_amount' => 2000,
                    'supplier_cost_hotel' => 115000,
                    'supplier_cost_transport' => 18000,
                    'supplier_cost_activities' => 12000,
                    'supplier_id' => $dmc?->id,
                    'status' => 'pending_confirmation',
                ]);
                app(TourService::class)->calculateAndConfirm($booking, true);
            }
        }
    }
}
