<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Settings\Models\Country;
use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaChecklistTemplate;
use App\Modules\Visa\Models\VisaCountry;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Models\VisaType;
use App\Modules\Visa\Services\VisaService;
use Illuminate\Database\Seeder;

class VisaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['tourist', 'Tourist Visa', 'ট্যুরিস্ট ভিসা', 'Leisure, holiday, and family visit visa processing from Dhaka.'],
            ['medical', 'Medical Visa', 'মেডিকেল ভিসা', 'Priority medical consultation & hospital treatment visa support.'],
            ['business', 'Business Visa', 'বিজনেস ভিসা', 'Trade fair, corporate meeting, and executive visit visas.'],
            ['student', 'Student Visa', 'স্টুডেন্ট ভিসা', 'University admission verification and complete student visa file preparation.'],
        ];

        $typeMap = [];
        foreach ($types as [$slug, $name, $nameBn, $desc]) {
            $typeMap[$slug] = VisaType::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'name_bn' => $nameBn, 'description' => $desc, 'is_active' => true]
            );
        }

        $visaPackages = [
            [
                'TH', 'tourist', 'thailand-tourist-visa', 'single', 30, 90, 5, 8, 10,
                'Royal Thai Embassy / VFS Global Dhaka', 4500, 2000, 500, 7500, true,
                ['Original Passport (valid >= 6 months)', '2 Recent White-Background Photos (3.5x4.5cm)', '6 Months Bank Statement & Solvency Certificate', 'NID / Birth Certificate Copy', 'NOC / Trade License Copy', 'Air Ticket & Hotel Booking Copy'],
            ],
            [
                'AE', 'tourist', 'dubai-uae-tourist-visa', 'single', 30, 60, 3, 5, 7,
                'UAE Immigration E-Visa Portal', 11500, 3000, 0, 15500, true,
                ['Clear Scanned Passport Bio Page (valid >= 6 months)', 'Recent Passport Size Photo', 'NID Copy', 'Previous Travel History Copy (if any)'],
            ],
            [
                'MY', 'tourist', 'malaysia-e-visa-tourist', 'single', 30, 90, 4, 6, 8,
                'Malaysia Official E-Visa Center', 3800, 2200, 0, 6500, true,
                ['Passport Bio Page Scan', 'Studio Photo (35x50mm White BG)', '6 Months Bank Statement (min BDT 1.5 Lac)', 'NOC / Student ID / Trade License'],
            ],
            [
                'SG', 'tourist', 'singapore-tourist-visa', 'single', 30, 63, 5, 7, 10,
                'Singapore Consulate Authorized Agent Dhaka', 4200, 2500, 300, 7800, true,
                ['Original Passport', 'Form 14A Completed & Signed', 'LOI (Letter of Introduction) V39A', 'Bank Statement (6 Months)', 'Visiting Card & NOC'],
            ],
            [
                'IN', 'medical', 'india-medical-visa', 'triple', 60, 180, 3, 7, 10,
                'IVAC Jamuna Future Park, Dhaka', 1000, 1800, 200, 3500, true,
                ['Original Passport & Old Passports', 'Hospital Appointment / Invitation Letter from India', 'Recent Medical Prescription & Diagnostic Reports', 'Bank Statement / Dollar Endorsement', 'Utility Bill & NID Copy'],
            ],
            [
                'GB', 'student', 'uk-student-visa-tier4', 'multiple', 365, 365, 15, 21, 25,
                'VFS Global UK Visa Centre Dhaka', 59000, 25000, 2500, 95000, true,
                ['Valid Passport', 'CAS (Confirmation of Acceptance for Studies) Letter', 'IELTS / English Proficiency Certificate', '28-Day Matured Bank Statement & Solvency', 'TB Test Certificate (IOM Dhaka)', 'Academic Transcripts & Certificates'],
            ],
            [
                'AE', 'business', 'uae-business-visa', 'single', 30, 60, 3, 5, 7,
                'Dubai Corporate Immigration Desk', 13500, 4000, 0, 18500, false,
                ['Passport Copy', 'Company Trade License (Notarized English)', 'Corporate Invitation Letter', '6 Months Company Bank Statement'],
            ],
            [
                'TR', 'tourist', 'turkey-sticker-tourist-visa', 'single', 30, 90, 10, 15, 18,
                'Reaya / Turkish Embassy Dhaka', 11000, 5000, 1000, 18500, true,
                ['Original Passport', 'Travel Health Insurance', '6 Months Bank Statement & Solvency', 'Trade License / NOC & Salary Slip', 'Hotel & Flight Reservation'],
            ],
        ];

        $vcMap = [];
        foreach ($visaPackages as [$countryCode, $typeSlug, $slug, $entry, $dur, $val, $minD, $maxD, $sla, $embassy, $embFee, $svcFee, $courFee, $sell, $featured, $checklist]) {
            $country = Country::query()->where('code', $countryCode)->first();
            $visaType = $typeMap[$typeSlug] ?? null;
            if ($country === null || $visaType === null) {
                continue;
            }

            $vc = VisaCountry::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'country_id' => $country->id,
                    'visa_type_id' => $visaType->id,
                    'entry_type' => $entry,
                    'duration_days' => $dur,
                    'validity_days' => $val,
                    'processing_days_min' => $minD,
                    'processing_days_max' => $maxD,
                    'sla_days' => $sla,
                    'embassy_name' => $embassy,
                    'embassy_fee' => $embFee,
                    'service_charge' => $svcFee,
                    'courier_fee' => $courFee,
                    'selling_price' => $sell,
                    'currency' => 'BDT',
                    'overview' => "End-to-end {$country->name} {$visaType->name} documentation review, appointment booking, and tracking from our Gulshan-2 Dhaka desk.",
                    'overview_bn' => "ঢাকার গুলশান-২ অফিস থেকে {$country->name_bn} {$visaType->name_bn} এর সম্পূর্ণ ডকুমেন্ট যাচাই, অ্যাপয়েন্টমেন্ট ও ট্র্যাকিং সেবা।",
                    'process_steps' => [
                        ['step' => '1', 'title' => 'Document Assessment', 'desc' => 'Our visa officer checks passport validity and financial eligibility.'],
                        ['step' => '2', 'title' => 'File Preparation & Appointment', 'desc' => 'Form filling, cover letter drafting, and VFS/Embassy slot booking.'],
                        ['step' => '3', 'title' => 'Submission & Live Tracking', 'desc' => 'Submission with SMS/online tracking until passport delivery.'],
                    ],
                    'faqs' => [
                        ['q' => 'How early should I apply?', 'a' => 'We recommend applying at least 3–4 weeks before your intended travel date.'],
                        ['q' => 'Is the embassy fee refundable if rejected?', 'a' => 'Embassy and VFS fees are strictly non-refundable; our service fee terms are detailed on your receipt.'],
                    ],
                    'refund_policy_on_rejection' => 'Embassy fee is non-refundable; 50% of agency service charge is adjustable towards re-application within 60 days.',
                    'is_featured' => $featured,
                    'is_active' => true,
                ]
            );

            $vcMap[$slug] = $vc;

            if ($vc->checklistTemplates()->count() === 0) {
                foreach ($checklist as $idx => $docTitle) {
                    VisaChecklistTemplate::query()->create([
                        'visa_country_id' => $vc->id,
                        'title' => $docTitle,
                        'is_mandatory' => true,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }

        // Seed demo Visa Files in various states
        if (VisaFile::query()->count() === 0) {
            $visaService = app(VisaService::class);
            $officer = User::query()->where('email', 'visa@safaralbarakah.com')->first();
            $visaAgent = Supplier::query()->where('supplier_code', 'SUP-VISAAGNT')->first();
            $kamal = Customer::query()->where('customer_code', 'CUST-2026-0001')->first();
            $corp = Customer::query()->where('customer_code', 'CUST-2026-0003')->first();
            $farzana = Customer::query()->where('customer_code', 'CUST-2026-0004')->first();

            if ($kamal !== null && isset($vcMap['thailand-tourist-visa'])) {
                $vc = $vcMap['thailand-tourist-visa'];
                $f1 = VisaFile::query()->create([
                    'file_number' => 'VS-202612-0001',
                    'customer_id' => $kamal->id,
                    'visa_country_id' => $vc->id,
                    'country_id' => $vc->country_id,
                    'visa_type_id' => $vc->visa_type_id,
                    'embassy_vfs' => $vc->embassy_name,
                    'embassy_fee' => $vc->embassy_fee,
                    'service_charge' => $vc->service_charge,
                    'courier_fee' => $vc->courier_fee,
                    'selling_price' => $vc->selling_price,
                    'status' => VisaStatus::DOCUMENTS_COLLECTING,
                    'officer_id' => $officer?->id,
                ]);
                $visaService->initializeFile($f1);
                $f1->documents()->take(4)->update(['status' => 'verified', 'verified_by' => $officer?->id, 'verified_at' => now()]);
                $visaService->recalculateCompletion($f1);
                $visaService->transitionStatus($f1, VisaStatus::SUBMITTED, 'Submitted to VFS Global Dhaka with complete bank solvency', false);
                $visaService->transitionStatus($f1, VisaStatus::UNDER_PROCESS, 'Application forwarded to Royal Thai Embassy', false);
            }

            if ($corp !== null && isset($vcMap['uae-business-visa'])) {
                $vc = $vcMap['uae-business-visa'];
                $f2 = VisaFile::query()->create([
                    'file_number' => 'VS-202612-0002',
                    'customer_id' => $corp->id,
                    'visa_country_id' => $vc->id,
                    'country_id' => $vc->country_id,
                    'visa_type_id' => $vc->visa_type_id,
                    'embassy_vfs' => $vc->embassy_name,
                    'processing_type' => 'urgent',
                    'supplier_id' => $visaAgent?->id,
                    'supplier_cost' => 14000,
                    'selling_price' => 18500,
                    'status' => VisaStatus::DOCUMENTS_VERIFIED,
                    'visa_number' => 'AE-2026-994821',
                    'visa_issue_date' => now()->subDays(2)->toDateString(),
                    'visa_expiry_date' => now()->addDays(58)->toDateString(),
                    'officer_id' => $officer?->id,
                ]);
                $visaService->initializeFile($f2);
                $f2->documents()->update(['status' => 'verified', 'verified_by' => $officer?->id, 'verified_at' => now()]);
                $visaService->recalculateCompletion($f2);
                $visaService->transitionStatus($f2, VisaStatus::APPROVED, 'UAE 30-Day Business E-Visa approved and uploaded', false);
            }

            if ($farzana !== null && isset($vcMap['malaysia-e-visa-tourist'])) {
                $vc = $vcMap['malaysia-e-visa-tourist'];
                $f3 = VisaFile::query()->create([
                    'file_number' => 'VS-202612-0003',
                    'customer_id' => $farzana->id,
                    'visa_country_id' => $vc->id,
                    'country_id' => $vc->country_id,
                    'visa_type_id' => $vc->visa_type_id,
                    'embassy_vfs' => $vc->embassy_name,
                    'embassy_fee' => $vc->embassy_fee,
                    'service_charge' => $vc->service_charge,
                    'selling_price' => $vc->selling_price,
                    'status' => VisaStatus::DOCUMENTS_COLLECTING,
                    'expected_result_date' => now()->subDays(1)->toDateString(),
                    'officer_id' => $officer?->id,
                ]);
                $visaService->initializeFile($f3);
            }
        }
    }
}
