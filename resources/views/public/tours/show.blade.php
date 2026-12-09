@extends('layouts.public')
@section('title', $package->seo_title ?: $package->localizedTitle() . ' — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-amber-300 uppercase">{{ $package->category }} · {{ $package->duration_days }} Days / {{ $package->duration_nights }} Nights</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold mt-1">{{ $package->localizedTitle() }}</h1>
        <p class="text-sm text-slate-300 mt-2">{{ $package->destination_text }} · ★ {{ $package->rating_avg }} ({{ $package->reviews_count }} reviews)</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-8">
        <img src="{{ $package->cover_image ?: '/images/demo/tour-maldives.svg' }}" alt="{{ $package->localizedTitle() }}" class="w-full h-72 object-cover rounded-2xl border">

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-4">Price Tiers (BDT)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Per Person</div><div class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($package->price_per_person) }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Per Couple</div><div class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($package->price_couple) }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Group Slab</div><div class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($package->price_group_slab) }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Child</div><div class="font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($package->price_child) }}</div></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3" x-data="{ openDay: 1 }">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-2">Day-Wise Itinerary</h2>
            @foreach($package->itineraryDays as $day)
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button type="button" @click="openDay = openDay === {{ $day->day_number }} ? 0 : {{ $day->day_number }}"
                            class="w-full px-5 py-3.5 text-left font-semibold text-sm flex justify-between items-center bg-slate-50">
                        <span>Day {{ $day->day_number }}: {{ $day->title }}</span>
                        <span class="text-emerald-700" x-text="openDay === {{ $day->day_number }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openDay === {{ $day->day_number }}" class="p-5 text-sm text-slate-600 space-y-1">
                        <p>{{ $day->description }}</p>
                        @if($day->meals)<p class="text-xs text-emerald-700 font-semibold">Meals: {{ $day->meals }}</p>@endif
                        @if($day->hotel_name)<p class="text-xs text-slate-500">Stay: {{ $day->hotel_name }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($package->departures->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-display text-xl font-bold text-[#0b192c] mb-3">Upcoming Departures</h2>
                <div class="space-y-2 text-sm">
                    @foreach($package->departures as $dep)
                        <div class="flex justify-between items-center p-3 rounded-xl bg-slate-50">
                            <span>{{ $dep->departure_date->format('d M Y') }}</span>
                            <span class="text-xs font-semibold text-emerald-700">{{ $dep->seatsLeft() }} seats available</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div>
        @include('public.partials.inquiry-form', [
            'service' => 'tour_package',
            'destination' => $package->title,
            'heading' => 'Request Booking / Custom Quote',
            'buttonText' => __('app.cta.book_now'),
        ])
    </div>
</section>
@endsection
