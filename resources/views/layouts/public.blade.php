<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', (string) $appSettings->get('seo_default_title', $appSettings->companyName()))</title>
    <meta name="description" content="@yield('meta_description', (string) $appSettings->get('seo_default_description'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $appSettings->companyName())">
    <meta property="og:description" content="@yield('meta_description', (string) $appSettings->get('seo_default_description'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => $appSettings->companyName('en'),
            'url' => url('/'),
            'telephone' => $appSettings->get('company_phone'),
            'email' => $appSettings->get('company_email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $appSettings->get('company_address'),
                'addressLocality' => 'Dhaka',
                'addressCountry' => 'BD',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-emerald-600 selection:text-white pb-16 lg:pb-0" x-data="{ mobileOpen: false, cookieDismissed: localStorage.getItem('tams_cookie_ok') === '1' }">
    {{-- Top Announcement Bar --}}
    @php
        $announcement = app()->getLocale() === 'bn'
            ? $appSettings->get('announcement_bar_bn')
            : $appSettings->get('announcement_bar_en');
    @endphp
    @if(filled($announcement))
        <div class="bg-[#060f1d] text-amber-200 text-xs py-2 px-4 border-b border-white/10">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <span class="font-medium">{{ $announcement }}</span>
                <div class="flex items-center gap-4 text-slate-300">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $appSettings->get('company_phone')) }}" class="hover:text-white transition">{{ $appSettings->get('company_phone') }}</a>
                    <span class="hidden sm:inline">|</span>
                    <span class="hidden sm:inline">ATAB: {{ $appSettings->get('license_atab') }} · HAAB: {{ $appSettings->get('license_haab') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Sticky Glass Header --}}
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#0b192c] to-emerald-700 text-amber-300 flex items-center justify-center font-display font-bold text-lg shadow-md">
                    SB
                </div>
                <div>
                    <div class="font-display font-bold text-lg leading-tight text-[#0b192c] group-hover:text-emerald-700 transition">
                        {{ $appSettings->companyName() }}
                    </div>
                    <div class="text-[11px] text-slate-500 hidden sm:block">{{ __('app.brand_tagline') }}</div>
                </div>
            </a>

            <nav class="hidden xl:flex items-center gap-6 text-sm font-semibold text-slate-700" aria-label="Main Navigation">
                <a href="{{ route('public.umrah.index') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.umrah') }}</a>
                <a href="{{ route('public.tours.index') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.tours') }}</a>
                <a href="{{ route('public.visa.index') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.visa') }}</a>
                <a href="{{ route('public.hotels') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.hotels') }}</a>
                <a href="{{ route('public.air-ticket') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.air_ticket') }}</a>
                <a href="{{ route('public.track') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.track') }}</a>
                <a href="{{ route('public.blog.index') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.blog') }}</a>
                <a href="{{ route('public.contact') }}" class="hover:text-emerald-700 transition">{{ __('app.nav.contact') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="flex items-center rounded-lg border border-slate-200 p-0.5 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-[#0b192c] text-white' : 'text-slate-600' }}">EN</a>
                    <a href="{{ route('locale.switch', 'bn') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'bn' ? 'bg-[#0b192c] text-white' : 'text-slate-600' }}">বাংলা</a>
                </div>

                @auth
                    <a href="{{ route('account.dashboard') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold hover:bg-emerald-100 transition">
                        {{ __('app.nav.portal') }}
                    </a>
                @else
                    <a href="{{ route('account.login') }}" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:border-emerald-600 hover:text-emerald-700 transition">
                        {{ __('app.nav.login') }}
                    </a>
                @endauth

                <a href="{{ route('public.contact') }}" class="hidden md:inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow-sm transition">
                    {{ __('app.cta.inquire_now') }}
                </a>

                <button type="button" @click="mobileOpen = !mobileOpen" class="xl:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div x-show="mobileOpen" x-cloak class="xl:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block py-2">{{ __('app.nav.home') }}</a>
            <a href="{{ route('public.umrah.index') }}" class="block py-2">{{ __('app.nav.umrah') }}</a>
            <a href="{{ route('public.tours.index') }}" class="block py-2">{{ __('app.nav.tours') }}</a>
            <a href="{{ route('public.visa.index') }}" class="block py-2">{{ __('app.nav.visa') }}</a>
            <a href="{{ route('public.hotels') }}" class="block py-2">{{ __('app.nav.hotels') }}</a>
            <a href="{{ route('public.air-ticket') }}" class="block py-2">{{ __('app.nav.air_ticket') }}</a>
            <a href="{{ route('public.track') }}" class="block py-2">{{ __('app.nav.track') }}</a>
            <a href="{{ route('public.offers') }}" class="block py-2">{{ __('app.nav.offers') }}</a>
            <a href="{{ route('public.blog.index') }}" class="block py-2">{{ __('app.nav.blog') }}</a>
            <a href="{{ route('public.about') }}" class="block py-2">{{ __('app.nav.about') }}</a>
            <a href="{{ route('public.contact') }}" class="block py-2">{{ __('app.nav.contact') }}</a>
            <div class="pt-2 border-t flex gap-2">
                <a href="{{ route('account.login') }}" class="flex-1 text-center py-2 rounded-xl border border-slate-300">{{ __('app.nav.portal') }}</a>
                <a href="/admin" class="flex-1 text-center py-2 rounded-xl bg-slate-900 text-white">{{ __('app.nav.admin_panel') }}</a>
            </div>
        </div>
    </header>

    @if(session('inquiry_success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-4 text-sm font-medium flex items-center justify-between">
                <span>{{ session('inquiry_success') }}</span>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Premium Footer --}}
    <footer class="bg-[#0b192c] text-slate-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="space-y-4">
                <div class="font-display text-2xl font-bold text-white">{{ $appSettings->companyName() }}</div>
                <p class="text-sm text-slate-400 leading-relaxed">{{ __('app.brand_tagline') }}</p>
                <div class="flex flex-wrap gap-2 text-[11px] font-semibold">
                    <span class="px-2.5 py-1 rounded-full bg-white/10 text-amber-300">ATAB {{ $appSettings->get('license_atab') }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-white/10 text-emerald-300">HAAB {{ $appSettings->get('license_haab') }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-white/10 text-sky-300">{{ $appSettings->get('license_toab') }}</span>
                </div>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Services</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('public.umrah.index') }}" class="hover:text-amber-300 transition">{{ __('app.nav.umrah') }}</a></li>
                    <li><a href="{{ route('public.umrah.guide') }}" class="hover:text-amber-300 transition">Umrah Guide & Checklist</a></li>
                    <li><a href="{{ route('public.tours.index') }}" class="hover:text-amber-300 transition">{{ __('app.nav.tours') }}</a></li>
                    <li><a href="{{ route('public.visa.index') }}" class="hover:text-amber-300 transition">{{ __('app.nav.visa') }}</a></li>
                    <li><a href="{{ route('public.hotels') }}" class="hover:text-amber-300 transition">{{ __('app.nav.hotels') }}</a></li>
                    <li><a href="{{ route('public.air-ticket') }}" class="hover:text-amber-300 transition">{{ __('app.nav.air_ticket') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Agency & Resources</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('public.about') }}" class="hover:text-amber-300 transition">{{ __('app.nav.about') }}</a></li>
                    <li><a href="{{ route('public.track') }}" class="hover:text-amber-300 transition">{{ __('app.nav.track') }}</a></li>
                    <li><a href="{{ route('public.offers') }}" class="hover:text-amber-300 transition">{{ __('app.nav.offers') }}</a></li>
                    <li><a href="{{ route('public.gallery') }}" class="hover:text-amber-300 transition">{{ __('app.nav.gallery') }}</a></li>
                    <li><a href="{{ route('public.testimonials') }}" class="hover:text-amber-300 transition">Client Reviews</a></li>
                    <li><a href="{{ route('public.faq') }}" class="hover:text-amber-300 transition">{{ __('app.nav.faq') }}</a></li>
                    <li><a href="/admin" class="hover:text-amber-300 transition">{{ __('app.nav.admin_panel') }}</a></li>
                </ul>
            </div>

            <div class="space-y-3 text-sm">
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Dhaka Head Office</h3>
                <p>{{ app()->getLocale() === 'bn' ? $appSettings->get('company_address_bn', $appSettings->get('company_address')) : $appSettings->get('company_address') }}</p>
                <p>Phone: <a href="tel:{{ $appSettings->get('company_phone') }}" class="text-white hover:text-amber-300">{{ $appSettings->get('company_phone') }}</a></p>
                <p>Email: <a href="mailto:{{ $appSettings->get('company_email') }}" class="text-white hover:text-amber-300">{{ $appSettings->get('company_email') }}</a></p>
                <p class="text-xs text-slate-400">{{ $appSettings->get('company_working_hours') }}</p>
            </div>
        </div>

        <div class="border-t border-white/10 py-6 px-4 text-xs text-slate-400">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
                <div>&copy; {{ date('Y') }} {{ $appSettings->companyName() }}. {{ __('app.footer.rights') }}</div>
                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('public.legal', 'privacy-policy') }}" class="hover:text-white">{{ __('app.footer.privacy') }}</a>
                    <a href="{{ route('public.legal', 'terms') }}" class="hover:text-white">{{ __('app.footer.terms') }}</a>
                    <a href="{{ route('public.legal', 'refund-policy') }}" class="hover:text-white">{{ __('app.footer.refund') }}</a>
                    <a href="{{ route('public.sitemap') }}" class="hover:text-white">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp CTA (Desktop) --}}
    @if($appSettings->get('whatsapp_floating_enabled', true))
        @php $waDigits = preg_replace('/[^0-9]/', '', (string) $appSettings->get('company_whatsapp', '8801711000100')); @endphp
        <a href="https://wa.me/{{ $waDigits }}?text={{ rawurlencode('Assalamu Alaikum! I would like to inquire about Umrah/Visa/Tour packages.') }}"
           target="_blank" rel="noopener"
           aria-label="Chat on WhatsApp"
           class="hidden lg:flex fixed bottom-6 right-6 z-40 items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-3 rounded-full shadow-2xl font-semibold text-sm transition hover:-translate-y-0.5">
            <span>{{ __('app.cta.whatsapp') }}</span>
        </a>
    @endif

    {{-- Mobile Bottom CTA Bar --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 grid grid-cols-3 text-center text-xs font-semibold shadow-lg">
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $appSettings->get('company_phone')) }}" class="py-3 text-slate-800 hover:bg-slate-50">{{ __('app.cta.call_us') }}</a>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (string) $appSettings->get('company_whatsapp')) }}" target="_blank" rel="noopener" class="py-3 bg-emerald-600 text-white">{{ __('app.cta.whatsapp') }}</a>
        <a href="{{ route('public.contact') }}" class="py-3 bg-[#0b192c] text-amber-300">{{ __('app.cta.inquire_now') }}</a>
    </div>

    {{-- Cookie Notice --}}
    <div x-show="!cookieDismissed" x-cloak class="fixed bottom-16 lg:bottom-6 left-4 z-40 max-w-sm bg-[#0b192c] text-white text-xs p-4 rounded-2xl shadow-2xl border border-white/10">
        <p class="text-slate-300 leading-relaxed">We use essential cookies to keep your language preference, portal session, and tracking experience secure.</p>
        <div class="mt-3 flex items-center justify-between">
            <a href="{{ route('public.legal', 'privacy-policy') }}" class="text-amber-300 underline">Privacy Policy</a>
            <button type="button" @click="cookieDismissed = true; localStorage.setItem('tams_cookie_ok', '1')" class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-semibold">Accept</button>
        </div>
    </div>
</body>
</html>
