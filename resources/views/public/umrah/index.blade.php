@extends('layouts.public')
@section('title', 'Umrah Packages From Dhaka — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-amber-400 font-bold">HAAB Licensed · {{ $appSettings->get('license_haab') }}</span>
            <h1 class="font-display text-4xl font-bold mt-1">Umrah Packages From Bangladesh</h1>
            <p class="text-slate-300 mt-2 text-sm max-w-2xl">Direct Haram-view 5-star, family comfort 4-star, and economy group departures with experienced Bangladeshi Muallim guides.</p>
        </div>
        <a href="{{ route('public.umrah.guide') }}" class="px-5 py-2.5 rounded-xl bg-amber-500 text-[#0b192c] font-bold text-xs">Umrah Guide & Visa Checklist</a>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="season" value="{{ request('season') }}" placeholder="Season (e.g. Ramadan, Winter)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <select name="stars" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Hotel Stars</option>
            <option value="5" @selected(request('stars') == '5')>5-Star Hotels</option>
            <option value="4" @selected(request('stars') == '4')>4-Star Hotels</option>
            <option value="3" @selected(request('stars') == '3')>3-Star Economy</option>
        </select>
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Quad Price (BDT)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-xl bg-emerald-700 text-white font-semibold text-sm py-2">Filter Packages</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($packages as $pkg)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col">
                <img src="{{ $pkg->cover_image ?: '/images/demo/umrah-makkah.svg' }}" alt="{{ $pkg->localizedName() }}" class="h-52 w-full object-cover">
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-xs font-bold text-emerald-700">{{ $pkg->duration_days }} Days ({{ $pkg->makkah_nights }}N Makkah · {{ $pkg->madinah_nights }}N Madinah)</span>
                        <h2 class="font-display text-xl font-bold text-[#0b192c] mt-1">{{ $pkg->localizedName() }}</h2>
                        <p class="text-xs text-slate-600 mt-2">Makkah: {{ $pkg->makkah_hotel }} ({{ $pkg->makkah_hotel_distance }})</p>
                        <p class="text-xs text-slate-600">Madinah: {{ $pkg->madinah_hotel }} ({{ $pkg->madinah_hotel_distance }})</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-slate-400">From Quad Sharing</div>
                            <div class="text-lg font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($pkg->price_quad) }}</div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('umrah.brochure', $pkg) }}" target="_blank" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold">PDF</a>
                            <a href="{{ route('public.umrah.show', $pkg->slug) }}" class="px-4 py-2 rounded-xl bg-[#0b192c] text-white text-xs font-semibold">Details</a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-12">No Umrah packages match your filters.</p>
        @endforelse
    </div>
</section>
@endsection
