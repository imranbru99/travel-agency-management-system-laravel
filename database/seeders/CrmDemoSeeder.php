<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Models\FamilyLink;
use App\Modules\Leads\Enums\LeadSource;
use App\Modules\Leads\Enums\LeadStatus;
use App\Modules\Leads\Enums\QuotationStatus;
use App\Modules\Leads\Models\FollowUp;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Models\LeadActivity;
use App\Modules\Leads\Models\Quotation;
use App\Modules\Leads\Models\QuotationItem;
use App\Modules\Leads\Services\QuotationService;
use Illuminate\Database\Seeder;

class CrmDemoSeeder extends Seeder
{
    public function run(): void
    {
        $sales = User::query()->where('email', 'sales@safaralbarakah.com')->first();
        $visa = User::query()->where('email', 'visa@safaralbarakah.com')->first();
        $umrah = User::query()->where('email', 'umrah@safaralbarakah.com')->first();
        $telecaller = User::query()->where('email', 'telecaller@safaralbarakah.com')->first();
        $customerUser = User::query()->where('email', 'customer@safaralbarakah.com')->first();

        $kamal = Customer::query()->updateOrCreate(
            ['customer_code' => 'CUST-2026-0001'],
            [
                'user_id' => $customerUser?->id,
                'type' => 'individual',
                'name' => 'Dr. Kamal Uddin Ahmed',
                'name_bn' => 'ডা. কামাল উদ্দিন আহমেদ',
                'phone' => '+8801711223344',
                'whatsapp' => '+8801711223344',
                'email' => 'customer@safaralbarakah.com',
                'address' => 'House 18, Road 7, Dhanmondi, Dhaka',
                'city' => 'Dhaka',
                'nid_number' => '1978269123456',
                'passport_number' => 'A04819283',
                'passport_issue_date' => now()->subYears(4),
                'passport_expiry_date' => now()->addYears(6),
                'passport_issue_place' => 'Dhaka',
                'dob' => '1978-05-14',
                'gender' => 'male',
                'source' => 'referral',
                'tags' => ['VIP', 'Umrah'],
                'assigned_to' => $sales?->id,
            ]
        );

        $nasreen = Customer::query()->updateOrCreate(
            ['customer_code' => 'CUST-2026-0002'],
            [
                'type' => 'individual',
                'name' => 'Mrs. Nasreen Akter',
                'name_bn' => 'মিসেস নাসরীন আক্তার',
                'phone' => '+8801711223345',
                'whatsapp' => '+8801711223345',
                'email' => 'nasreen.akter@example.com',
                'address' => 'House 18, Road 7, Dhanmondi, Dhaka',
                'city' => 'Dhaka',
                'passport_number' => 'A04819284',
                'passport_issue_date' => now()->subYears(3),
                'passport_expiry_date' => now()->addMonths(4),
                'passport_issue_place' => 'Dhaka',
                'dob' => '1982-09-22',
                'gender' => 'female',
                'source' => 'referral',
                'tags' => ['Family', 'Umrah'],
                'assigned_to' => $sales?->id,
            ]
        );

        $corporate = Customer::query()->updateOrCreate(
            ['customer_code' => 'CUST-2026-0003'],
            [
                'type' => 'corporate',
                'company_name' => 'Bengal Horizon Textiles Ltd.',
                'name' => 'Engr. Tariqul Islam',
                'name_bn' => 'ইঞ্জি. তারিকুল ইসলাম',
                'phone' => '+8801819334455',
                'whatsapp' => '+8801819334455',
                'email' => 'tariq@bengalhorizon.com',
                'address' => 'Level 9, Banani Commercial Area, Dhaka',
                'city' => 'Dhaka',
                'passport_number' => 'E09928172',
                'passport_issue_date' => now()->subYears(2),
                'passport_expiry_date' => now()->addYears(8),
                'passport_issue_place' => 'Dhaka',
                'dob' => '1984-01-10',
                'gender' => 'male',
                'source' => 'corporate',
                'tags' => ['Corporate', 'Business Visa'],
                'assigned_to' => $visa?->id,
            ]
        );

        Customer::query()->updateOrCreate(
            ['customer_code' => 'CUST-2026-0004'],
            [
                'type' => 'individual',
                'name' => 'Farzana Rahman',
                'name_bn' => 'ফারজানা রহমান',
                'phone' => '+8801911556677',
                'whatsapp' => '+8801911556677',
                'email' => 'farzana.r@example.com',
                'address' => 'Sector 4, Uttara, Dhaka',
                'city' => 'Dhaka',
                'passport_number' => 'B07718291',
                'passport_issue_date' => now()->subYears(1),
                'passport_expiry_date' => now()->addYears(9),
                'passport_issue_place' => 'Dhaka',
                'dob' => '1995-11-03',
                'gender' => 'female',
                'source' => 'facebook',
                'tags' => ['Honeymoon', 'Tour'],
                'assigned_to' => $sales?->id,
            ]
        );

        FamilyLink::query()->firstOrCreate(
            ['head_customer_id' => $kamal->id, 'member_customer_id' => $nasreen->id],
            ['relationship' => 'spouse', 'notes' => 'Travelling together for Umrah']
        );

        $leadData = [
            ['LD-202612-0001', 'Mahfuzur Rahman', '+8801712001122', LeadSource::WEBSITE, 'umrah', 'Makkah & Madinah', 380000, LeadStatus::NEW, $umrah?->id],
            ['LD-202612-0002', 'Sharmeen Chowdhury', '+8801712001133', LeadSource::FACEBOOK, 'visa', 'Thailand Tourist Visa', 12000, LeadStatus::CONTACTED, $visa?->id],
            ['LD-202612-0003', 'Imran Hossain', '+8801712001144', LeadSource::WHATSAPP, 'tour_package', 'Maldives & Sri Lanka', 210000, LeadStatus::QUOTED, $sales?->id],
            ['LD-202612-0004', 'Nadia Karim', '+8801712001155', LeadSource::WALK_IN, 'hotel', 'Dubai 5-Star Stay', 145000, LeadStatus::FOLLOW_UP, $telecaller?->id],
            ['LD-202612-0005', 'Rezaul Karim', '+8801712001166', LeadSource::REFERRAL, 'visa', 'UK Student Visa', 95000, LeadStatus::WON, $visa?->id],
        ];

        foreach ($leadData as [$code, $name, $phone, $source, $service, $dest, $budget, $status, $assignee]) {
            $lead = Lead::query()->updateOrCreate(
                ['lead_code' => $code],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'whatsapp' => $phone,
                    'source' => $source,
                    'interested_service' => $service,
                    'destination' => $dest,
                    'budget' => $budget,
                    'currency' => 'BDT',
                    'travel_date' => now()->addDays(45),
                    'travelers_count' => 2,
                    'status' => $status,
                    'assigned_to' => $assignee,
                    'notes' => "Interested in {$dest} from Dhaka.",
                ]
            );

            LeadActivity::query()->firstOrCreate(
                ['lead_id' => $lead->id, 'summary' => 'Initial consultation call completed'],
                ['user_id' => $assignee, 'channel' => 'call', 'activity_at' => now()->subDays(1)]
            );

            if ($status !== LeadStatus::WON) {
                FollowUp::query()->firstOrCreate(
                    ['lead_id' => $lead->id, 'subject' => "Follow up with {$name} on {$dest}"],
                    [
                        'assigned_to' => $assignee,
                        'channel' => 'whatsapp',
                        'due_at' => $status === LeadStatus::FOLLOW_UP ? now()->subHours(5) : now()->addDays(2),
                        'status' => 'pending',
                    ]
                );
            }
        }

        $quote = Quotation::query()->updateOrCreate(
            ['quote_number' => 'QT-202612-0001'],
            [
                'customer_id' => $corporate->id,
                'title' => 'Executive Business Visa & Dubai 4-Night Stay',
                'quote_date' => now()->toDateString(),
                'valid_until' => now()->addDays(7)->toDateString(),
                'currency' => 'BDT',
                'exchange_rate' => 1,
                'discount_amount' => 3000,
                'tax_amount' => 0,
                'status' => QuotationStatus::SENT,
                'terms' => "1. 50% advance upon confirmation.\n2. Hotel check-in subject to UAE passport validity >= 6 months.",
                'assigned_to' => $sales?->id,
            ]
        );

        if ($quote->items()->count() === 0) {
            QuotationItem::query()->create([
                'quotation_id' => $quote->id,
                'service_type' => 'visa',
                'description' => 'UAE 30-Day Business Visa Processing (2 Pax)',
                'quantity' => 2,
                'unit_price' => 16500,
                'cost_price' => 13000,
                'sort_order' => 1,
            ]);
            QuotationItem::query()->create([
                'quotation_id' => $quote->id,
                'service_type' => 'hotel',
                'description' => 'JW Marriott Marquis Dubai — 4 Nights Deluxe Room with Breakfast',
                'quantity' => 4,
                'unit_price' => 24000,
                'cost_price' => 20500,
                'sort_order' => 2,
            ]);
            app(QuotationService::class)->recalculate($quote);
        }
    }
}
