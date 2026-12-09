@extends('layouts.public')
@section('title', 'Client Reviews & Testimonials — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Verified Traveler Reviews</h1>
        <p class="text-slate-300 mt-2 text-sm">Rated 4.9/5 across Umrah families, corporate travelers, and international tourists.</p>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($testimonials as $tm)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="text-amber-500">{{ str_repeat('★', $tm->rating) }}</div>
            <p class="text-sm text-slate-700 leading-relaxed">"{{ $tm->localizedQuote() }}"</p>
            <div class="pt-3 border-t border-slate-100">
                <div class="font-bold text-sm text-[#0b192c]">{{ $tm->author_name }}</div>
                <div class="text-xs text-slate-500">{{ $tm->author_role }}</div>
            </div>
        </div>
    @endforeach
</section>
@endsection
