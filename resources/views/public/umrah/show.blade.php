@extends('layouts.public')
@section('title', $package->seo_title ?: $package->localizedName() . ' — ' . $appSettings->companyName())
@section('meta_description', $package->seo_description ?: "Umrah package {$package->name} from Dhaka.")

@push('schema')
@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $package->name,
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'BDT',
            'price' => (string) $package->price_quad,
            'availability' => 'https://schema.org/InStock',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<section class="bg-[#0b192c] text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold text-amber-300 uppercase">{{ $package->season }} · {{ $package->duration_days }} Days</span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold mt-1">{{ $package->localizedName() }}</h1>
            <p class="text-sm text-slate-300 mt-2">{{ $package->makkah_nights }} Nights Makkah ({{ $package->makkah_hotel }}) · {{ $package->madinah_nights }} Nights Madinah ({{ $package->madinah_hotel }})</p>
        </div>
        <a href="{{ route('umrah.brochure', $package) }}" target="_blank" class="px-5 py-3 rounded-xl bg-amber-500 text-[#0b192c] font-bold text-xs">
            {{ __('app.cta.download_brochure') }} (PDF)
        </a>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-8">
        <img src="{{ $package->cover_image ?: '/images/demo/umrah-makkah.svg' }}" alt="{{ $package->localizedName() }}" class="w-full h-72 object-cover rounded-2xl border border-slate-200">

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-4">Pricing by Room Sharing</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                @foreach(['Quad Sharing' => $package->price_quad, 'Triple Sharing' => $package->price_triple, 'Double Sharing' => $package->price_double, 'Single Room' => $package->price_single, 'Child (2–11y)' => $package->price_child, 'Infant (<2y)' => $package->price_infant] as $label => $price)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="text-xs text-slate-500">{{ $label }}</div>
                        <div class="text-lg font-bold text-emerald-700 mt-1">{{ \App\Modules\System\Support\Money::format($price) }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($package->groups->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-display text-xl font-bold text-[#0b192c] mb-4">Upcoming Group Departures</h2>
                <div class="space-y-3">
                    @foreach($package->groups as $g)
                        <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 text-sm">
                            <div>
                                <div class="font-bold text-[#0b192c]">{{ $g->name }}</div>
                                <div class="text-xs text-slate-600">{{ $g->departure_date->format('d M Y') }} – {{ $g->return_date->format('d M Y') }} · Guide: {{ $g->guide_name ?? 'TBA' }}</div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-700 text-white text-xs font-semibold">{{ $g->seatsRemaining() }} seats left</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-bold text-emerald-800 mb-3">Package Inclusions</h3>
                <ul class="space-y-2 text-sm text-slate-700">
                    @foreach($package->inclusions ?? [] as $inc)
                        <li>✓ {{ is_array($inc) ? implode(' ', $inc) : $inc }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-bold text-rose-800 mb-3">Exclusions</h3>
                <ul class="space-y-2 text-sm text-slate-700">
                    @foreach($package->exclusions ?? [] as $exc)
                        <li>✕ {{ is_array($exc) ? implode(' ', $exc) : $exc }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div>
        @include('public.partials.inquiry-form', [
            'service' => 'umrah',
            'destination' => $package->name,
            'heading' => 'Book / Inquire This Umrah Package',
            'buttonText' => __('app.cta.book_now'),
        ])
    </div>
</section>
@endsection
