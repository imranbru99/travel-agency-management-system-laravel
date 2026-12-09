<?php

namespace Database\Seeders;

use App\Modules\Settings\Models\Branch;
use App\Modules\Settings\Services\SettingsService;
use Illuminate\Database\Seeder;

class SettingsAndBranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::query()->updateOrCreate(
            ['code' => 'DHAKA-HQ'],
            [
                'name' => 'Dhaka Head Office (Gulshan-2)',
                'name_bn' => 'ঢাকা প্রধান কার্যালয় (গুলশান-২)',
                'address' => 'House 42, Road 113/A, Gulshan-2, Dhaka 1212, Bangladesh',
                'address_bn' => 'বাড়ি ৪২, রোড ১১৩/এ, গুলশান-২, ঢাকা ১২১২, বাংলাদেশ',
                'phone' => '+880 1711-000100',
                'email' => 'info@safaralbarakah.com',
                'is_default' => true,
                'is_active' => true,
            ]
        );

        $settings = app(SettingsService::class);
        $defaults = [
            ['company_name', 'Safar Al-Barakah Travels & Tours', 'company', 'string', true],
            ['company_name_bn', 'সফর আল-বারাকাহ ট্রাভেলস অ্যান্ড ট্যুরস', 'company', 'string', true],
            ['company_tagline', 'Curated Umrah, Global Visa & Bespoke Travel from Dhaka', 'company', 'string', true],
            ['company_tagline_bn', 'ঢাকা থেকে বিশ্বস্ত উমরাহ, ভিসা ও আন্তর্জাতিক ভ্রমণ সেবা', 'company', 'string', true],
            ['company_phone', '+880 1711-000100', 'company', 'string', true],
            ['company_whatsapp', '+8801711000100', 'company', 'string', true],
            ['company_email', 'info@safaralbarakah.com', 'company', 'string', true],
            ['company_working_hours', 'Sat–Thu: 9:30 AM – 7:00 PM (Asia/Dhaka)', 'company', 'string', true],
            ['company_address', 'House 42, Road 113/A, Gulshan-2, Dhaka 1212, Bangladesh', 'company', 'string', true],
            ['company_address_bn', 'বাড়ি ৪২, রোড ১১৩/এ, গুলশান-২, ঢাকা ১২১২, বাংলাদেশ', 'company', 'string', true],
            ['license_atab', 'ATAB-04821', 'company', 'string', true],
            ['license_haab', 'HAAB-1192', 'company', 'string', true],
            ['license_toab', 'CAAB-0004921', 'company', 'string', true],
            ['company_tin_bin', 'BIN 004192837-0101', 'company', 'string', true],
            ['base_currency', 'BDT', 'finance', 'string', true],
            ['default_tax_percent', '0', 'finance', 'decimal', false],
            ['exchange_rate_usd', '122.000000', 'finance', 'decimal', true],
            ['exchange_rate_sar', '32.500000', 'finance', 'decimal', true],
            ['exchange_rate_eur', '132.000000', 'finance', 'decimal', true],
            ['invoice_prefix', 'INV', 'finance', 'string', false],
            ['receipt_prefix', 'MR', 'finance', 'string', false],
            ['visa_prefix', 'VS', 'finance', 'string', false],
            ['umrah_prefix', 'UM', 'finance', 'string', false],
            ['hotel_prefix', 'HB', 'finance', 'string', false],
            ['tour_prefix', 'TP', 'finance', 'string', false],
            ['invoice_footer_note', 'Thank you for choosing Safar Al-Barakah Travels & Tours. All payments are non-transferable and subject to supplier & embassy policies.', 'finance', 'string', true],
            ['sms_provider', 'log', 'notifications', 'string', false],
            ['sms_enabled', true, 'notifications', 'boolean', false],
            ['sms_sender_id', 'SAFARBD', 'notifications', 'string', false],
            ['manual_payment_instructions', "bKash Merchant: 01711-000100 (Make Payment)\nNagad Merchant: 01711-000100\nBank: City Bank PLC, Gulshan Branch, A/C: 1102938475001, Name: Safar Al-Barakah Travels & Tours", 'payment', 'string', true],
            ['sslcommerz_enabled', false, 'payment', 'boolean', false],
            ['enable_ticket_sales_entry', true, 'features', 'boolean', false],
            ['enable_supplier_login', true, 'features', 'boolean', false],
            ['enable_watermark_downloads', true, 'features', 'boolean', false],
            ['whatsapp_floating_enabled', true, 'website', 'boolean', true],
            ['announcement_bar_en', 'Ramadan & Shawwal 2027 Umrah Groups Now Open — Limited Haram-View Seats!', 'website', 'string', true],
            ['announcement_bar_bn', 'রমজান ও শাওয়াল ২০২৭ উমরাহ গ্রুপের বুকিং চলছে — সীমিত আসন!', 'website', 'string', true],
            ['seo_default_title', 'Safar Al-Barakah Travels & Tours | Umrah, Visa, Tour Packages & Hotels in Dhaka', 'seo', 'string', true],
            ['seo_default_description', 'Premier Dhaka travel agency specializing in Umrah packages, tourist/medical/student/business visa processing, curated international & domestic tours, and worldwide hotel bookings.', 'seo', 'string', true],
            ['social_facebook', 'https://facebook.com/safaralbarakahbd', 'seo', 'string', true],
            ['social_instagram', 'https://instagram.com/safaralbarakahbd', 'seo', 'string', true],
            ['social_youtube', 'https://youtube.com/@safaralbarakahbd', 'seo', 'string', true],
            ['google_maps_embed', 'https://www.google.com/maps?q=Gulshan+2+Dhaka&output=embed', 'seo', 'string', true],
        ];

        foreach ($defaults as [$key, $value, $group, $type, $isPublic]) {
            $settings->set($key, $value, $group, $type, $isPublic);
        }
    }
}
