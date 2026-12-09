<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Website\Models\Banner;
use App\Modules\Website\Models\BlogCategory;
use App\Modules\Website\Models\BlogPost;
use App\Modules\Website\Models\CmsPage;
use App\Modules\Website\Models\Faq;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class WebsiteCmsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->generateDemoArtworks();

        $banners = [
            ['hero', 'Sacred Umrah Journeys Crafted With Care From Dhaka', 'ঢাকা থেকে বিশ্বস্ত ও আরামদায়ক উমরাহ যাত্রা', '5-Star Clock Tower Makkah & Madinah hotels, experienced Bangladeshi Muallim guides, and transparent BDT installment plans.', '৫-স্টার হারাম-ভিউ হোটেল, অভিজ্ঞ মুয়াল্লিম ও সহজ কিস্তি সুবিধা।', 'Explore Umrah Packages', 'উমরাহ প্যাকেজ দেখুন', '/umrah', '/images/demo/hero-umrah.svg', 1],
            ['hero', 'Curated International Holidays & Honeymoon Escapes', 'আন্তর্জাতিক হলিডে ও হানিমুন ট্যুর প্যাকেজ', 'Maldives water villas, Turkey heritage tours, Thailand islands & Dubai luxury itineraries tailored from Gulshan-2.', 'মালদ্বীপ, তুরস্ক, থাইল্যান্ড ও দুবাইয়ের সেরা ট্যুর প্যাকেজ।', 'Browse Tour Packages', 'ট্যুর প্যাকেজ দেখুন', '/tours', '/images/demo/hero-maldives.svg', 2],
            ['hero', 'Global Visa Processing With 98.4% File Accuracy', 'বিশ্বস্ত গ্লোবাল ভিসা প্রসেসিং সেবা', 'Tourist, Medical, Business & Student visa preparation with embassy checklists and real-time online file tracking.', 'ট্যুরিস্ট, মেডিকেল, বিজনেস ও স্টুডেন্ট ভিসার সম্পূর্ণ সহায়তা।', 'Check Visa Requirements', 'ভিসা তথ্য দেখুন', '/visa', '/images/demo/hero-visa.svg', 3],
            ['promo', 'Ramadan 2027 Early-Bird Umrah — Save BDT 15,000 Per Pilgrim', 'রমজান ২০২৭ আর্লি-বার্ড উমরাহ অফার — ১৫,০০০ টাকা ছাড়', 'Book before cut-off to lock 5-star Haram courtyard rooms with 30% booking advance.', 'সীমিত সময়ের জন্য ৫-স্টার হারাম-ভিউ হোটেলে বিশেষ ছাড়।', 'Claim Early-Bird Seat', 'আসন বুক করুন', '/umrah', '/images/demo/umrah-makkah.svg', 1],
        ];

        foreach ($banners as [$pos, $title, $titleBn, $sub, $subBn, $cta, $ctaBn, $url, $img, $order]) {
            Banner::query()->updateOrCreate(
                ['position' => $pos, 'title' => $title],
                [
                    'title_bn' => $titleBn,
                    'subtitle' => $sub,
                    'subtitle_bn' => $subBn,
                    'cta_text' => $cta,
                    'cta_text_bn' => $ctaBn,
                    'cta_url' => $url,
                    'image_path' => $img,
                    'sort_order' => $order,
                    'is_active' => true,
                ]
            );
        }

        $legalPages = [
            ['privacy-policy', 'Privacy Policy', 'গোপনীয়তা নীতিমালা', '<p>Safar Al-Barakah Travels & Tours protects client passport, NID, and financial documents using encrypted storage and private signed URLs. Data is used strictly for visa embassies, hotel reservations, and Umrah Ministry of Hajj registration.</p><p>Clients may export or request deletion of non-statutory personal data anytime via the Customer Portal.</p>'],
            ['terms', 'Terms & Conditions', 'শর্তাবলী', '<p>All travel packages, Umrah bookings, and hotel reservations are subject to supplier confirmation and embassy approval. Passports must hold at least 6 months validity from return date. Official receipts are issued for every payment.</p>'],
            ['refund-policy', 'Refund & Cancellation Policy', 'রিফান্ড ও বাতিলকরণ নীতি', '<p>Embassy visa fees and issued air tickets are non-refundable per diplomatic and airline rules. Hotel and Umrah land-package cancellations follow supplier cut-off slabs and require written approval via our Accounts & Management desk.</p>'],
        ];

        foreach ($legalPages as [$slug, $title, $titleBn, $body]) {
            CmsPage::query()->updateOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'title_bn' => $titleBn, 'body' => $body, 'is_published' => true]
            );
        }

        $categories = [
            ['umrah-guides', 'Umrah Guides', 'উমরাহ গাইড'],
            ['visa-tips', 'Visa & Embassy Tips', 'ভিসা টিপস'],
            ['destinations', 'Destination Guides', 'ভ্রমণ গাইড'],
        ];
        $catMap = [];
        foreach ($categories as [$slug, $name, $nameBn]) {
            $catMap[$slug] = BlogCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'name_bn' => $nameBn]);
        }

        $author = User::query()->where('email', 'content@safaralbarakah.com')->first();
        $posts = [
            [
                'slug' => 'complete-umrah-packing-and-nusuk-guide-bangladesh',
                'cat' => 'umrah-guides',
                'title' => 'Complete Umrah Packing & Nusuk Rawdah Permit Guide for Bangladeshi Pilgrims',
                'title_bn' => 'বাংলাদেশি হাজীদের জন্য উমরাহ প্রস্তুতি ও নুসুক রওজা পারমিট গাইড',
                'excerpt' => 'Essential items to carry from Dhaka, Ihram guidelines, and step-by-step Nusuk app booking for Rawdah Sharif.',
                'content' => '<h2>Preparing From Dhaka</h2><p>Performing Umrah is a lifelong spiritual milestone. Prepare two sets of comfortable unstitched Ihram cotton cloth, fragrance-free soap, comfortable sandals, and a light prayer mat.</p><h2>Nusuk App for Rawdah Sharif</h2><p>Register on the official Nusuk app once your Umrah visa number is issued. Our Madinah ground team assists every group pilgrim with confirmed Rawdah entry slots.</p>',
                'img' => '/images/demo/blog-umrah.svg',
            ],
            [
                'slug' => 'how-to-prepare-strong-bank-statement-for-visa-dhaka',
                'cat' => 'visa-tips',
                'title' => 'How to Prepare a Strong Bank Statement & Solvency Certificate for Tourist Visas',
                'title_bn' => 'ট্যুরিস্ট ভিসার জন্য সঠিক ব্যাংক স্টেটমেন্ট ও সলভেন্সি প্রস্তুত করার নিয়ম',
                'excerpt' => 'Avoid common documentation pitfalls when applying for Thailand, Singapore, Turkey, or UK visas from Bangladesh.',
                'content' => '<h2>Consistency Matters More Than Last-Minute Deposits</h2><p>Embassies review 6 months of genuine transaction history. Avoid sudden large lump-sum cash deposits right before applying, and match your bank statement with TIN/IT-10B or salary slips.</p>',
                'img' => '/images/demo/blog-visa.svg',
            ],
            [
                'slug' => 'best-time-to-visit-maldives-and-thailand-from-dhaka',
                'cat' => 'destinations',
                'title' => 'Best Seasons to Visit Maldives, Thailand & Turkey From Dhaka',
                'title_bn' => 'ঢাকা থেকে মালদ্বীপ, থাইল্যান্ড ও তুরস্ক ভ্রমণের সেরা সময়',
                'excerpt' => 'Compare weather windows, off-peak resort deals, and visa lead times for your next family or honeymoon getaway.',
                'content' => '<h2>November to April: Ideal Beach Weather</h2><p>Both Maldives and Phuket enjoy calm turquoise seas from November through April. For Cappadocia hot air balloons, April–June and September–October offer crisp clear skies.</p>',
                'img' => '/images/demo/blog-tours.svg',
            ],
        ];

        foreach ($posts as $p) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'blog_category_id' => $catMap[$p['cat']]->id,
                    'title' => $p['title'],
                    'title_bn' => $p['title_bn'],
                    'excerpt' => $p['excerpt'],
                    'content' => $p['content'],
                    'cover_image' => $p['img'],
                    'author_id' => $author?->id,
                    'reading_minutes' => 5,
                    'published_at' => now()->subDays(3),
                    'is_published' => true,
                ]
            );
        }

        $testimonials = [
            ['Dr. Kamal Uddin Ahmed', 'Dhanmondi, Dhaka · Royal Umrah Pilgrim', 'umrah', 5, 'Alhamdulillah, from our Gulshan office briefing to Swissôtel Clock Tower check-in and Haramain train transfers, every promise was delivered with sincerity.'],
            ['Engr. Tariqul Islam', 'Managing Director, Bengal Horizon Textiles', 'visa', 5, 'Our corporate UAE & UK business visas and Dubai hotel vouchers were handled seamlessly with itemized tax invoices and zero delays.'],
            ['Farzana & Tanveer', 'Uttara, Dhaka · Maldives Honeymoon', 'tour', 5, 'Our overwater villa honeymoon in Maldives was unforgettable — private speedboat transfer, candlelight dinner, and 24/7 WhatsApp support from Dhaka!'],
        ];

        foreach ($testimonials as [$name, $role, $svc, $rating, $quote]) {
            Testimonial::query()->updateOrCreate(
                ['author_name' => $name],
                ['author_role' => $role, 'service_type' => $svc, 'rating' => $rating, 'quote' => $quote, 'is_featured' => true, 'is_active' => true]
            );
        }

        $faqs = [
            ['umrah', 'Can I pay for my Umrah package in installments?', 'আমি কি কিস্তিতে উমরাহ প্যাকেজের টাকা পরিশোধ করতে পারব?', 'Yes! We offer a 3-stage installment schedule: 30% booking advance, 40% upon visa/hotel confirmation, and 30% 10 days prior to departure.', 'হ্যাঁ, ৩০% অগ্রিম, ৪০% ভিসা ও হোটেল নিশ্চিতকরণে এবং বাকি ৩০% যাত্রার ১০ দিন পূর্বে পরিশোধ করা যায়।', 1],
            ['visa', 'How can I track my visa file status?', 'আমি কীভাবে আমার ভিসা ফাইলের অবস্থা জানতে পারব?', 'Visit our Track Status page, enter your Visa File Number (e.g. VS-202612-0001) and last 4 digits of your phone or passport for real-time updates.', 'আমাদের ট্র্যাক স্ট্যাটাস পেজে গিয়ে ফাইল নম্বর ও মোবাইল বা পাসপোর্টের শেষ ৪ ডিজিট দিয়ে লাইভ স্ট্যাটাস দেখুন।', 2],
            ['hotels', 'Do you provide official prepaid hotel vouchers for embassy submission?', 'অ্যাম্বাসির জন্য কি অফিসিয়াল হোটেল ভাউচার দেওয়া হয়?', 'Yes, we issue branded QR-verified hotel vouchers directly linked to our contracted suppliers in Makkah, Madinah, Dubai, Bangkok, Singapore, and worldwide.', 'হ্যাঁ, আমাদের কনট্রাক্টেড সাপ্লায়ারের মাধ্যমে কিউআর-কোড যুক্ত অফিসিয়াল হোটেল ভাউচার প্রদান করা হয়।', 3],
            ['payments', 'What payment methods are accepted in Dhaka?', 'ঢাকায় কোন কোন মাধ্যমে পেমেন্ট করা যায়?', 'We accept City Bank transfers, bKash/Nagad merchant payments, POS cards, cheques, and cash at our Gulshan-2 counter with official money receipts.', 'সিটি ব্যাংক ট্রান্সফার, বিকাশ/নগদ মার্চেন্ট, কার্ড ও গুলশান-২ অফিসে নগদ পেমেন্ট গ্রহণ করা হয়।', 4],
        ];

        foreach ($faqs as [$cat, $q, $qBn, $a, $aBn, $order]) {
            Faq::query()->updateOrCreate(
                ['question' => $q],
                ['category' => $cat, 'question_bn' => $qBn, 'answer' => $a, 'answer_bn' => $aBn, 'sort_order' => $order, 'is_active' => true]
            );
        }

        $gallery = [
            ['umrah', 'Masjid Al-Haram Makkah View', '/images/demo/umrah-makkah.svg', 1],
            ['umrah', 'Masjid An-Nabawi Madinah', '/images/demo/umrah-madinah.svg', 2],
            ['tours', 'Maldives Lagoon Villas', '/images/demo/tour-maldives.svg', 3],
            ['tours', 'Cappadocia Sunrise Balloons', '/images/demo/tour-turkey.svg', 4],
            ['tours', 'Dubai Marina & Burj Khalifa', '/images/demo/tour-dubai.svg', 5],
            ['tours', 'Phi Phi Island Phuket', '/images/demo/tour-thailand.svg', 6],
        ];

        foreach ($gallery as [$cat, $title, $url, $order]) {
            GalleryItem::query()->updateOrCreate(
                ['title' => $title],
                ['type' => 'photo', 'category' => $cat, 'media_url' => $url, 'thumbnail_url' => $url, 'sort_order' => $order, 'is_active' => true]
            );
        }
    }

    private function generateDemoArtworks(): void
    {
        $dir = public_path('images/demo');
        File::ensureDirectoryExists($dir);

        $artworks = [
            'hero-umrah.svg' => ['#061626', '#047857', '#d97706', 'MAKKAH & MADINAH', 'Sacred Umrah Journeys From Dhaka'],
            'hero-maldives.svg' => ['#082f49', '#0284c7', '#fbbf24', 'CURATED HOLIDAYS', 'Maldives · Thailand · Turkey · Dubai'],
            'hero-visa.svg' => ['#0f172a', '#1e3a8a', '#10b981', 'GLOBAL VISA DESK', 'Tourist · Medical · Business · Student'],
            'umrah-makkah.svg' => ['#062019', '#065f46', '#f59e0b', 'MAKKAH AL-MUKARRAMAH', '5-Star Haram Courtyard Packages'],
            'umrah-madinah.svg' => ['#0b1f1a', '#047857', '#fde68a', 'MADINAH AL-MUNAWWARAH', 'Family Comfort Umrah Batches'],
            'umrah-economy.svg' => ['#0f172a', '#0d9488', '#fbbf24', 'GROUP UMRAH', '10-Day Economy Value Packages'],
            'tour-maldives.svg' => ['#0c4a6e', '#06b6d4', '#fde047', 'MALDIVES', 'Overwater Villa Honeymoon'],
            'tour-thailand.svg' => ['#134e4a', '#10b981', '#f59e0b', 'THAILAND', 'Bangkok & Phuket Islands'],
            'tour-turkey.svg' => ['#3b0764', '#be123c', '#fbbf24', 'TURKEY', 'Istanbul & Cappadocia'],
            'tour-dubai.svg' => ['#1e1b4b', '#b45309', '#fde68a', 'DUBAI & ABU DHABI', 'Skyline & Desert Safari'],
            'tour-coxsbazar.svg' => ['#0f172a', '#0369a1', '#34d399', 'BANGLADESH', 'Cox\'s Bazar & Saint Martin'],
            'hotel-makkah.svg' => ['#064e3b', '#0f172a', '#fbbf24', 'SWISSÔTEL MAKKAH', 'Direct Haram Access'],
            'hotel-dubai.svg' => ['#0f172a', '#334155', '#f59e0b', 'JW MARRIOTT DUBAI', '5-Star Business Bay'],
            'hotel-bangkok.svg' => ['#1e293b', '#047857', '#fbbf24', 'AMARI BANGKOK', 'Pratunam Luxury Stay'],
            'hotel-singapore.svg' => ['#0f172a', '#1d4ed8', '#38bdf8', 'MARINA BAY', 'Singapore Signature Stay'],
            'blog-umrah.svg' => ['#064e3b', '#0b192c', '#fbbf24', 'UMRAH GUIDE', 'Nusuk & Packing Checklist'],
            'blog-visa.svg' => ['#0b192c', '#1e40af', '#34d399', 'VISA ADVISORY', 'Embassy Bank Solvency Tips'],
            'blog-tours.svg' => ['#0c4a6e', '#047857', '#fde047', 'TRAVEL SEASONS', 'Best Months to Travel'],
        ];

        foreach ($artworks as $filename => [$c1, $c2, $accent, $eyebrow, $headline]) {
            $safeEyebrow = htmlspecialchars($eyebrow, ENT_XML1);
            $safeHeadline = htmlspecialchars($headline, ENT_XML1);
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 675" width="1200" height="675">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <radialGradient id="glow" cx="80%" cy="20%" r="55%">
      <stop offset="0%" stop-color="{$accent}" stop-opacity="0.35"/>
      <stop offset="100%" stop-color="{$accent}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="1200" height="675" fill="url(#bg)"/>
  <rect width="1200" height="675" fill="url(#glow)"/>
  <circle cx="960" cy="180" r="190" fill="none" stroke="{$accent}" stroke-opacity="0.22" stroke-width="2"/>
  <circle cx="960" cy="180" r="125" fill="none" stroke="#ffffff" stroke-opacity="0.14" stroke-width="1.5"/>
  <path d="M0 540 Q320 430 620 510 T1200 470 L1200 675 L0 675 Z" fill="#000000" fill-opacity="0.22"/>
  <text x="80" y="305" font-family="Georgia, serif" font-size="22" font-weight="bold" letter-spacing="6" fill="{$accent}">{$safeEyebrow}</text>
  <text x="80" y="365" font-family="Georgia, serif" font-size="44" font-weight="bold" fill="#ffffff">{$safeHeadline}</text>
  <rect x="80" y="395" width="90" height="4" rx="2" fill="{$accent}"/>
</svg>
SVG;
            File::put($dir.DIRECTORY_SEPARATOR.$filename, $svg);
        }
    }
}
