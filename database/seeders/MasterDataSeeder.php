<?php

namespace Database\Seeders;

use App\Modules\Settings\Models\Airline;
use App\Modules\Settings\Models\City;
use App\Modules\Settings\Models\Country;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['SA', 'Saudi Arabia', 'সৌদি আরব', 'Middle East', 'SAR', '🇸🇦', true, ['Makkah', 'Madinah', 'Jeddah', 'Riyadh']],
            ['AE', 'United Arab Emirates', 'সংযুক্ত আরব আমিরাত', 'Middle East', 'AED', '🇦🇪', true, ['Dubai', 'Abu Dhabi', 'Sharjah']],
            ['TH', 'Thailand', 'থাইল্যান্ড', 'Southeast Asia', 'THB', '🇹🇭', true, ['Bangkok', 'Phuket', 'Pattaya', 'Krabi']],
            ['MY', 'Malaysia', 'মালয়েশিয়া', 'Southeast Asia', 'MYR', '🇲🇾', true, ['Kuala Lumpur', 'Langkawi', 'Penang']],
            ['SG', 'Singapore', 'সিঙ্গাপুর', 'Southeast Asia', 'SGD', '🇸🇬', true, ['Singapore']],
            ['IN', 'India', 'ভারত', 'South Asia', 'INR', '🇮🇳', true, ['Kolkata', 'New Delhi', 'Chennai', 'Mumbai', 'Vellore']],
            ['TR', 'Turkey', 'তুরস্ক', 'Europe/Asia', 'TRY', '🇹🇷', true, ['Istanbul', 'Cappadocia', 'Antalya']],
            ['GB', 'United Kingdom', 'যুক্তরাজ্য', 'Europe', 'GBP', '🇬🇧', true, ['London', 'Manchester']],
            ['US', 'United States', 'যুক্তরাষ্ট্র', 'North America', 'USD', '🇺🇸', true, ['New York', 'Los Angeles']],
            ['CA', 'Canada', 'কানাডা', 'North America', 'CAD', '🇨🇦', true, ['Toronto', 'Vancouver']],
            ['AU', 'Australia', 'অস্ট্রেলিয়া', 'Oceania', 'AUD', '🇦🇺', true, ['Sydney', 'Melbourne']],
            ['FR', 'France (Schengen)', 'ফ্রান্স (শেঞ্জেন)', 'Europe', 'EUR', '🇫🇷', true, ['Paris', 'Nice']],
            ['MV', 'Maldives', 'মালদ্বীপ', 'South Asia', 'USD', '🇲🇻', false, ['Male', 'Maafushi']],
            ['BD', 'Bangladesh', 'বাংলাদেশ', 'South Asia', 'BDT', '🇧🇩', false, ['Dhaka', 'Cox\'s Bazar', 'Sylhet', 'Sajek', 'Bandarban', 'Sundarbans']],
        ];

        foreach ($countries as [$code, $name, $nameBn, $region, $currency, $flag, $isVisa, $cities]) {
            $country = Country::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'name_bn' => $nameBn,
                    'region' => $region,
                    'currency_code' => $currency,
                    'flag_emoji' => $flag,
                    'is_visa_destination' => $isVisa,
                    'is_active' => true,
                ]
            );

            foreach ($cities as $cityName) {
                City::query()->firstOrCreate(
                    ['country_id' => $country->id, 'name' => $cityName],
                    ['is_popular' => true, 'is_active' => true]
                );
            }
        }

        $airlines = [
            ['BG', 'Biman Bangladesh Airlines'],
            ['BS', 'US-Bangla Airlines'],
            ['SV', 'Saudia (Saudi Arabian Airlines)'],
            ['EK', 'Emirates'],
            ['QR', 'Qatar Airways'],
            ['TK', 'Turkish Airlines'],
            ['SQ', 'Singapore Airlines'],
            ['MH', 'Malaysia Airlines'],
            ['TG', 'Thai Airways'],
            ['6E', 'IndiGo'],
        ];

        foreach ($airlines as [$iata, $name]) {
            Airline::query()->updateOrCreate(
                ['iata_code' => $iata],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}
