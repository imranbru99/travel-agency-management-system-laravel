@extends('layouts.public')
@section('title', 'Worldwide Hotel Bookings — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Handpicked Worldwide Hotel Bookings</h1>
        <p class="text-slate-300 mt-2 text-sm">Contracted wholesale rates in Makkah, Madinah, Dubai, Bangkok, Singapore, Istanbul & Cox's Bazar with prepaid official hotel vouchers.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
        @foreach($hotels as $hotel)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $hotel->cover_image ?: '/images/demo/hotel-dubai.svg' }}" alt="{{ $hotel->name }}" class="h-44 w-full object-cover">
                <div class="p-5 space-y-2">
                    <div class="text-xs text-amber-500 font-bold">{{ str_repeat('★', $hotel->star_rating) }} · {{ $hotel->city_name }}</div>
                    <h2 class="font-display text-lg font-bold text-[#0b192c]">{{ $hotel->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $hotel->address }}</p>
                </div>
            </article>
        @endforeach
    </div>
    <div>
        @include('public.partials.inquiry-form', [
            'service' => 'hotel',
            'destination' => 'Hotel Booking Request',
            'heading' => 'Request a Contract Hotel Quote',
            'buttonText' => 'Get Manual Hotel Quote',
        ])
    </div>
</section>
@endsection
