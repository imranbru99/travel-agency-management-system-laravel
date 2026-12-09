@extends('layouts.public')
@section('title', 'Visa Processing Services — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">{{ $activeType ? $activeType->localizedName() : 'Global Visa Processing From Dhaka' }}</h1>
        <p class="text-slate-300 mt-2 text-sm">Tourist, Medical, Business & Student visa preparation with verified document checklists.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('public.visa.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold {{ $activeType === null ? 'bg-[#0b192c] text-amber-300' : 'bg-white border border-slate-200' }}">All Visa Types</a>
            @foreach($visaTypes as $vt)
                <a href="{{ route('public.visa.type', $vt->slug) }}" class="px-4 py-2 rounded-xl text-xs font-semibold {{ $activeType?->id === $vt->id ? 'bg-[#0b192c] text-amber-300' : 'bg-white border border-slate-200' }}">
                    {{ $vt->localizedName() }}
                </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('public.visa.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search country..." class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold">Search</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($visaCountries as $vc)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-emerald-500 hover:shadow-lg transition flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl">{{ $vc->country->flag_emoji ?? '🌍' }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold">{{ $vc->visaType->localizedName() }}</span>
                    </div>
                    <h2 class="font-display text-xl font-bold text-[#0b192c] mt-3">{{ $vc->displayTitle() }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $vc->embassy_name }}</p>
                    <p class="text-xs text-slate-600 mt-2">Processing: {{ $vc->processing_days_min }}–{{ $vc->processing_days_max }} working days · {{ $vc->duration_days }} days stay</p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div class="font-bold text-emerald-700 text-lg">{{ \App\Modules\System\Support\Money::format($vc->selling_price) }}</div>
                    <a href="{{ route('public.visa.show', $vc->slug) }}" class="px-4 py-2 rounded-xl bg-[#0b192c] text-white text-xs font-semibold">Checklist & Apply</a>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-12">No visa destinations found.</p>
        @endforelse
    </div>
</section>
@endsection
