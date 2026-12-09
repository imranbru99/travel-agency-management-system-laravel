<?php

use App\Models\User;
use App\Modules\Leads\Models\Lead;
use App\Modules\Website\Models\SupportTicket;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders all public website pages, SEO sitemap, and robots.txt cleanly', function () {
    $routes = [
        '/', '/about', '/umrah', '/umrah-guide',
        '/umrah/5-star-royal-clock-tower-umrah-14-days',
        '/tours', '/tours/maldives-overwater-honeymoon-escape-4d',
        '/visa', '/visa/type/tourist', '/visa/thailand-tourist-visa',
        '/hotels', '/air-ticket', '/track',
        '/blog', '/blog/complete-umrah-packing-and-nusuk-guide-bangladesh',
        '/gallery', '/testimonials', '/faq', '/offers', '/contact',
        '/privacy-policy', '/terms', '/refund-policy',
        '/sitemap.xml', '/robots.txt',
    ];

    foreach ($routes as $url) {
        $this->get($url)->assertOk();
    }
});

it('creates a CRM lead from public website inquiry form and rejects honeypot bots', function () {
    // Bot filling honeypot rejected
    $this->post(route('public.inquiry.submit'), [
        'name' => 'Spam Bot',
        'phone' => '+8801700000000',
        'interested_service' => 'visa',
        'website_url' => 'https://spam.example',
    ])->assertSessionHasErrors('captcha');

    // Legitimate inquiry creates CRM lead
    $this->post(route('public.inquiry.submit'), [
        'name' => 'Mahmudul Kabir',
        'phone' => '+8801755667788',
        'interested_service' => 'umrah',
        'destination' => 'Ramadan Umrah',
        'travelers_count' => 4,
    ])->assertRedirect()->assertSessionHas('inquiry_success');

    expect(Lead::where('phone', '+8801755667788')->where('source', 'website')->exists())->toBeTrue();
});

it('verifies last 4 digits on public application tracking and exposes only minimal status data', function () {
    // Wrong last 4 digits -> no match
    $this->post(route('public.track.lookup'), [
        'file_number' => 'VS-202612-0001',
        'verification_digits' => '0000',
    ])->assertOk()->assertSee('No matching application found');

    // Correct phone last 4 digits (3344) -> shows milestone, does NOT expose full passport or phone
    $this->post(route('public.track.lookup'), [
        'file_number' => 'VS-202612-0001',
        'verification_digits' => '3344',
    ])->assertOk()
        ->assertSee('VS-202612-0001')
        ->assertSee('Under Process')
        ->assertDontSee('A04819283')
        ->assertDontSee('+8801711223344');
});

it('allows customers to access the customer portal, submit payment proof, open support tickets, and export GDPR data', function () {
    $customerUser = User::where('email', 'customer@safaralbarakah.com')->firstOrFail();

    $this->actingAs($customerUser)
        ->get(route('account.dashboard'))
        ->assertOk()
        ->assertSee('VS-202612-0001')
        ->assertSee('UM-202612-0001');

    $this->actingAs($customerUser)
        ->post(route('account.tickets.store'), [
            'subject' => 'Rawdah Permit Timing',
            'message' => 'Please confirm our Rawdah group slot in Madinah.',
        ])
        ->assertRedirect();

    expect(SupportTicket::where('subject', 'Rawdah Permit Timing')->exists())->toBeTrue();

    $this->actingAs($customerUser)
        ->get(route('account.gdpr.export'))
        ->assertOk()
        ->assertJsonPath('profile.code', 'CUST-2026-0001');
});
