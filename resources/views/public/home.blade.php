@extends('layouts.public')

@section('content')
{{-- Cinematic Hero Slider + Tabbed Inquiry Bar --}}
<section class="relative bg-[#060f1d] text-white overflow-hidden">
    <div class="swiper" data-swiper="hero">
        <div class="swiper-wrapper">
            @forelse($heroBanners as $banner)
                <div class="swiper-slide relative min-h-[560px] flex items-center">
                    <img src="{{ $banner->image_path ?: '/images/demo/hero-umrah.svg' }}" alt="{{ $banner->localizedTitle() }}" class="absolute inset-0 w-full h-full object-cover opacity-55">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#060f1d] via-[#060f1d]/80 to-transparent"></div>
                    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
                        <div class="max-w-2xl space-y-5">
                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/15 border border-amber-300/30 text-amber-300 text-xs font-semibold tracking-wide">
                                {{ $appSettings->companyName() }} · Dhaka
                            </span>
                            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
                                {{ $banner->localizedTitle() }}
                            </h1>
                            <p class="text-slate-200 text-base sm:text-lg leading-relaxed">
                                {{ $banner->localizedSubtitle() }}
                            </p>
                            <div class="flex flex-wrap gap-3 pt-2">
                                <a href="{{ $banner->cta_url ?: route('public.umrah.index') }}" class="px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-lg transition">
                                    {{ $banner->localizedCta() }}
                                </a>
                                <a href="{{ route('public.track') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur border border-white/20 text-white font-semibold text-sm transition">
                                    {{ __('app.cta.track_application') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide relative min-h-[540px] flex items-center bg-gradient-to-br from-[#060f1d] to-emerald-950">
                    <div class="max-w-7xl mx-auto px-4 py-20">
                        <h1 class="font-display text-5xl font-bold">{{ $appSettings->companyName() }}</h1>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
    </div>

    {{-- Tabbed Quick Inquiry Bar --}}
    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-12" x-data="{ tab: 'umrah' }">
        <div class="bg-white text-slate-900 rounded-2xl shadow-2xl border border-slate-200 p-5 sm:p-6">
            <div class="flex flex-wrap gap-2 border-b border-slate-100 pb-4 mb-4">
                @foreach(['umrah' => 'Umrah', 'tour_package' => 'Tour Packages', 'visa' => 'Visa Processing', 'hotel' => 'Hotel Booking'] as $k => $lbl)
                    <button type="button" @click="tab = '{{ $k }}'"
                            :class="tab === '{{ $k }}' ? 'bg-[#0b192c] text-amber-300' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition">
                        {{ $lbl }}
                    </button>
                @endforeach
            </div>
            <form method="POST" action="{{ route('public.inquiry.submit') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @csrf
                <input type="hidden" name="interested_service" :value="tab">
                <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">
                <input type="text" name="name" required placeholder="Your Name *" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <input type="tel" name="phone" required placeholder="Phone / WhatsApp *" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <input type="text" name="destination" placeholder="Destination / Country" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <input type="date" name="travel_date" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <button type="submit" class="rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm py-2.5 px-4 shadow transition">
                    {{ __('app.cta.inquire_now') }}
                </button>
            </form>
        </div>
    </div>
</section>

{{-- Trust Stats Strip --}}
<section class="bg-white border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
        <div>
            <div class="font-display text-3xl sm:text-4xl font-bold text-emerald-700">15+</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Years Serving Dhaka Travelers</div>
        </div>
        <div>
            <div class="font-display text-3xl sm:text-4xl font-bold text-[#0b192c]">18,500+</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Happy Pilgrims & Travelers</div>
        </div>
        <div>
            <div class="font-display text-3xl sm:text-4xl font-bold text-amber-600">98.4%</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Visa Documentation Success</div>
        </div>
        <div>
            <div class="font-display text-3xl sm:text-4xl font-bold text-emerald-700">240+</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Guided Umrah Groups Completed</div>
        </div>
    </div>
</section>

{{-- Featured Umrah Packages --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs uppercase tracking-widest font-bold text-emerald-700">Sacred Journeys</span>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#0b192c] mt-1">Featured Umrah Packages</h2>
        </div>
        <a href="{{ route('public.umrah.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">View All Umrah Packages &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($umrahPackages as $pkg)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition group flex flex-col">
                <div class="relative h-52 overflow-hidden bg-slate-900">
                    <img src="{{ $pkg->cover_image ?: '/images/demo/umrah-makkah.svg' }}" alt="{{ $pkg->localizedName() }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#0b192c]/90 text-amber-300 text-xs font-semibold">{{ $pkg->duration_days }} Days · {{ $pkg->season }}</span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-display text-xl font-bold text-[#0b192c] group-hover:text-emerald-700 transition">
                            <a href="{{ route('public.umrah.show', $pkg->slug) }}">{{ $pkg->localizedName() }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-2">
                            Makkah: {{ $pkg->makkah_hotel }} ({{ $pkg->makkah_hotel_stars }}★) · Madinah: {{ $pkg->madinah_hotel }}
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] uppercase text-slate-400">Starting Quad</div>
                            <div class="text-lg font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($pkg->price_quad) }}</div>
                        </div>
                        <a href="{{ route('public.umrah.show', $pkg->slug) }}" class="px-4 py-2 rounded-xl bg-[#0b192c] text-white text-xs font-semibold hover:bg-emerald-700 transition">
                            {{ __('app.cta.view_details') }}
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Popular Tour Packages --}}
<section class="bg-white py-20 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs uppercase tracking-widest font-bold text-amber-600">Curated Holidays</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#0b192c] mt-1">Popular Tour Packages</h2>
            </div>
            <a href="{{ route('public.tours.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Explore All Tours &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($tourPackages as $tour)
                <article class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition group flex flex-col">
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ $tour->cover_image ?: '/images/demo/tour-maldives.svg' }}" alt="{{ $tour->localizedTitle() }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-[#0b192c] text-[11px] font-bold uppercase">{{ $tour->category }}</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <div class="text-xs text-slate-500">{{ $tour->destination_text }} · {{ $tour->duration_days }}D/{{ $tour->duration_nights }}N</div>
                            <h3 class="font-display text-lg font-bold text-[#0b192c] mt-1">
                                <a href="{{ route('public.tours.show', $tour->slug) }}" class="hover:text-emerald-700">{{ $tour->localizedTitle() }}</a>
                            </h3>
                        </div>
                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                            <span class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($tour->price_per_person) }}</span>
                            <a href="{{ route('public.tours.show', $tour->slug) }}" class="text-xs font-semibold text-[#0b192c] hover:text-emerald-700">Details &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Visa Services by Country --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs uppercase tracking-widest font-bold text-emerald-700">Global Mobility</span>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#0b192c] mt-1">Visa Processing From Dhaka</h2>
        </div>
        <a href="{{ route('public.visa.index') }}" class="text-sm font-semibold text-emerald-700">All Visa Countries &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($visaCountries as $vc)
            <a href="{{ route('public.visa.show', $vc->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-emerald-500 hover:shadow-lg transition flex items-start justify-between gap-4">
                <div>
                    <div class="text-2xl mb-2">{{ $vc->country->flag_emoji ?? '🌍' }}</div>
                    <h3 class="font-display text-lg font-bold text-[#0b192c]">{{ $vc->displayTitle() }}</h3>
                    <p class="text-xs text-slate-500 mt-1">Processing: {{ $vc->processing_days_min }}–{{ $vc->processing_days_max }} working days · {{ ucfirst($vc->entry_type) }} Entry</p>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-xs text-slate-400">From</div>
                    <div class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($vc->selling_price) }}</div>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Why Choose Us & How It Works --}}
<section class="bg-[#0b192c] text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
        <div class="space-y-6">
            <span class="text-xs uppercase tracking-widest font-bold text-amber-400">Why Safar Al-Barakah</span>
            <h2 class="font-display text-3xl sm:text-4xl font-bold leading-tight">Transparent Pricing, Licensed Expertise & Dedicated Dhaka Support</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                @foreach([
                    ['ATAB & HAAB Licensed', 'Registered Dhaka agency with verified Saudi & global hotel contracts.'],
                    ['Live Application Tracking', 'Track every visa & Umrah milestone online with QR status slips.'],
                    ['Dedicated Visa & Umrah Officers', 'Specialist consultants handle checklists, VFS appointments & Nusuk permits.'],
                    ['Zero Hidden Fees', 'Itemized invoices, official money receipts & flexible installment schedules.'],
                ] as [$t, $d])
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                        <h3 class="font-semibold text-amber-300 text-sm">{{ $t }}</h3>
                        <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-2xl p-8 space-y-5">
            <h3 class="font-display text-2xl font-bold text-white">How It Works</h3>
            @foreach([
                ['01', 'Share Your Plan', 'Inquire online, via WhatsApp, or visit our Gulshan-2 Dhaka office.'],
                ['02', 'Tailored Proposal & Checklist', 'Receive an itemized quote and exact document checklist.'],
                ['03', 'Processing & Live Updates', 'Track submission, hotel confirmation & receipts in your Customer Portal.'],
                ['04', 'Travel With Peace of Mind', 'Receive branded vouchers, pilgrim ID cards & 24/7 WhatsApp helpline.'],
            ] as [$num, $title, $desc])
                <div class="flex items-start gap-4">
                    <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0">{{ $num }}</span>
                    <div>
                        <div class="font-semibold text-sm">{{ $title }}</div>
                        <p class="text-xs text-slate-300 mt-0.5">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials Slider --}}
@if($testimonials->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs uppercase tracking-widest font-bold text-emerald-700">Client Trust</span>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#0b192c] mt-1">Stories From Our Travelers</h2>
    </div>
    <div class="swiper pb-12" data-swiper="testimonials">
        <div class="swiper-wrapper">
            @foreach($testimonials as $tm)
                <div class="swiper-slide">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-full flex flex-col justify-between space-y-4">
                        <div>
                            <div class="text-amber-500 text-sm">{{ str_repeat('★', $tm->rating) }}</div>
                            <p class="text-sm text-slate-700 mt-3 leading-relaxed">"{{ $tm->localizedQuote() }}"</p>
                        </div>
                        <div class="pt-3 border-t border-slate-100">
                            <div class="font-semibold text-sm text-[#0b192c]">{{ $tm->author_name }}</div>
                            <div class="text-xs text-slate-500">{{ $tm->author_role }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
@endif

{{-- Gallery Strip & Latest Blog Posts --}}
<section class="bg-white border-y border-slate-200 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        @if($galleryItems->isNotEmpty())
            <div>
                <div class="flex items-end justify-between mb-6">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0b192c]">Travel Moments & Groups</h2>
                    <a href="{{ route('public.gallery') }}" class="text-sm font-semibold text-emerald-700">Full Gallery &rarr;</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                    @foreach($galleryItems as $g)
                        <div class="rounded-2xl overflow-hidden aspect-square bg-slate-100 relative group">
                            <img src="{{ $g->media_url }}" alt="{{ $g->localizedTitle() }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($latestPosts->isNotEmpty())
            <div>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <span class="text-xs uppercase tracking-widest font-bold text-emerald-700">Travel Guide</span>
                        <h2 class="font-display text-3xl font-bold text-[#0b192c] mt-1">Latest Tips & Visa Guides</h2>
                    </div>
                    <a href="{{ route('public.blog.index') }}" class="text-sm font-semibold text-emerald-700">All Articles &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestPosts as $post)
                        <article class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 hover:shadow-md transition">
                            <img src="{{ $post->cover_image ?: '/images/demo/blog-umrah.svg' }}" alt="{{ $post->localizedTitle() }}" loading="lazy" class="h-44 w-full object-cover">
                            <div class="p-5 space-y-2">
                                <div class="text-xs text-emerald-700 font-semibold">{{ $post->category?->localizedName() ?? 'Travel Guide' }} · {{ $post->reading_minutes }} min read</div>
                                <h3 class="font-display text-lg font-bold text-[#0b192c]">
                                    <a href="{{ route('public.blog.show', $post->slug) }}" class="hover:text-emerald-700">{{ $post->localizedTitle() }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $post->localizedExcerpt() }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Partner Strip, FAQ Snippet & Newsletter CTA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-16">
    <div class="text-center">
        <p class="text-xs uppercase tracking-widest text-slate-400 font-semibold mb-5">Trusted Hospitality & Global Aviation Partners</p>
        <div class="flex flex-wrap justify-center gap-4 sm:gap-8 text-sm font-bold text-slate-400">
            <span>SAUDIA</span><span>EMIRATES</span><span>QATAR AIRWAYS</span><span>TURKISH AIRLINES</span><span>SWISSÔTEL MAKKAH</span><span>PULLMAN ZAMZAM</span><span>MARRIOTT</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="space-y-3" x-data="{ openFaq: 0 }">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-4">Frequently Asked Questions</h2>
            @foreach($faqs as $idx => $faq)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? -1 : {{ $idx }}" class="w-full text-left px-5 py-4 font-semibold text-sm flex justify-between items-center">
                        <span>{{ $faq->localizedQuestion() }}</span>
                        <span class="text-emerald-700" x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" class="px-5 pb-4 text-xs text-slate-600 leading-relaxed">
                        {{ $faq->localizedAnswer() }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-gradient-to-br from-[#0b192c] to-emerald-900 text-white rounded-2xl p-8 space-y-5 shadow-xl">
            <h2 class="font-display text-2xl font-bold">Ready to Plan Your Next Journey?</h2>
            <p class="text-sm text-slate-200">Subscribe for early-bird Ramadan Umrah seat releases, seasonal holiday deals, and visa embassy updates.</p>
            @if(session('newsletter_success'))
                <div class="text-xs bg-emerald-500/20 border border-emerald-400/40 rounded-xl p-3 text-emerald-200">{{ session('newsletter_success') }}</div>
            @endif
            <form method="POST" action="{{ route('public.newsletter.subscribe') }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="email" name="email" required placeholder="Enter your email address" class="flex-1 rounded-xl bg-white/10 border border-white/20 px-4 py-3 text-sm text-white placeholder:text-slate-300 focus:outline-none focus:border-amber-300">
                <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0b192c] font-bold text-sm transition">Subscribe</button>
            </form>
            <div class="pt-3 border-t border-white/10 flex flex-wrap gap-3">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (string) $appSettings->get('company_whatsapp')) }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold">WhatsApp Consultation</a>
                <a href="{{ route('public.contact') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold">Visit Gulshan-2 Office</a>
            </div>
        </div>
    </div>
</section>
@endsection
