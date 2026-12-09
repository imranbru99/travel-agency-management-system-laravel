@extends('layouts.public')
@section('title', 'Special Offers & Promotions — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Seasonal Offers & Early-Bird Deals</h1>
        <p class="text-slate-300 mt-2 text-sm">Limited-seat discounts on Umrah groups and international holidays from Dhaka.</p>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    @foreach($promos as $promo)
        <div class="bg-gradient-to-r from-[#0b192c] to-emerald-900 text-white rounded-2xl p-8 flex flex-wrap items-center justify-between gap-6">
            <div>
                <h2 class="font-display text-2xl font-bold">{{ $promo->localizedTitle() }}</h2>
                <p class="text-sm text-slate-200 mt-1">{{ $promo->localizedSubtitle() }}</p>
            </div>
            <a href="{{ $promo->cta_url ?: route('public.contact') }}" class="px-6 py-3 rounded-xl bg-amber-500 text-[#0b192c] font-bold text-sm">{{ $promo->localizedCta() }}</a>
        </div>
    @endforeach
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($umrah as $pkg)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
                <span class="text-xs font-bold text-emerald-700 uppercase">Umrah Offer</span>
                <h3 class="font-display text-lg font-bold">{{ $pkg->localizedName() }}</h3>
                <div class="text-emerald-700 font-bold">{{ \App\Modules\System\Support\Money::format($pkg->price_quad) }}</div>
                <a href="{{ route('public.umrah.show', $pkg->slug) }}" class="inline-block text-xs font-semibold underline">Book Now &rarr;</a>
            </div>
        @endforeach
    </div>
</section>
@endsection
