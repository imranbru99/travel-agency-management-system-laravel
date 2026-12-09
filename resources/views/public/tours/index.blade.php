@extends('layouts.public')
@section('title', 'Tour Packages — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Curated Domestic & International Tour Packages</h1>
        <p class="text-slate-300 mt-2 text-sm">Handcrafted holidays from Dhaka with transparent pricing and verified 4★/5★ partners.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            @foreach(['all' => 'All', 'international' => 'International', 'domestic' => 'Domestic (BD)', 'honeymoon' => 'Honeymoon', 'group' => 'Group', 'corporate' => 'Corporate'] as $cat => $label)
                <a href="{{ route('public.tours.index', ['category' => $cat]) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold {{ $activeCategory === $cat ? 'bg-[#0b192c] text-amber-300' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="category" value="{{ $activeCategory }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search destination..." class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
            <select name="sort" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <option value="">Featured</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                <option value="duration" @selected(request('sort') === 'duration')>Shortest Duration</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($packages as $tour)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col">
                <img src="{{ $tour->cover_image ?: '/images/demo/tour-maldives.svg' }}" alt="{{ $tour->localizedTitle() }}" class="h-52 w-full object-cover">
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-xs uppercase font-bold text-emerald-700">{{ $tour->category }} · {{ $tour->duration_days }}D/{{ $tour->duration_nights }}N</span>
                        <h2 class="font-display text-xl font-bold text-[#0b192c] mt-1">{{ $tour->localizedTitle() }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ $tour->destination_text }}</p>
                        <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $tour->localizedSummary() }}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-slate-400">Per Person</div>
                            <div class="text-lg font-bold text-emerald-700">{{ \App\Modules\System\Support\Money::format($tour->price_per_person) }}</div>
                        </div>
                        <a href="{{ route('public.tours.show', $tour->slug) }}" class="px-4 py-2 rounded-xl bg-[#0b192c] text-white text-xs font-semibold">View Itinerary</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-12">No tour packages found.</p>
        @endforelse
    </div>
</section>
@endsection
