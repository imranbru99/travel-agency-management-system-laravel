@extends('layouts.public')
@section('title', 'Track Your Application — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs uppercase tracking-widest text-amber-400 font-bold">Real-Time Status Lookup</span>
        <h1 class="font-display text-4xl font-bold mt-2">{{ __('app.cta.track_application') }}</h1>
        <p class="text-slate-300 mt-2 text-sm">Enter your File / Booking Number and the last 4 digits of your registered phone or passport number.</p>
    </div>
</section>

<section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
    <form method="POST" action="{{ route('public.track.lookup') }}" class="bg-white rounded-2xl border border-slate-200 shadow-lg p-6 sm:p-8 space-y-4">
        @csrf
        <input type="text" name="website_url" class="hidden" tabindex="-1" autocomplete="off">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">File / Booking Number *</label>
                <input type="text" name="file_number" value="{{ old('file_number', $prefillFile) }}" required placeholder="e.g. VS-202612-0001"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Last 4 Digits (Phone or Passport) *</label>
                <input type="text" name="verification_digits" value="{{ old('verification_digits') }}" required maxlength="4" minlength="4" placeholder="e.g. 3344"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono uppercase">
            </div>
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition">
            Check Current Status
        </button>
    </form>

    @if($errorMessage)
        <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 p-4 text-sm">{{ $errorMessage }}</div>
    @endif

    @if($result)
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-md p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase text-emerald-700">{{ $result['type'] }}</span>
                    <h2 class="font-display text-2xl font-bold text-[#0b192c]">{{ $result['reference'] }}</h2>
                    <p class="text-sm text-slate-600">{{ $result['title'] }}</p>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">{{ $result['status'] }}</span>
            </div>

            <div>
                <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                    <span>Document / Processing Progress</span>
                    <span>{{ $result['completion'] }}%</span>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $result['completion'] }}%"></div>
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="font-bold text-sm text-[#0b192c]">Status Timeline</h3>
                @foreach($result['timeline'] as $item)
                    <div class="flex gap-3 text-sm border-l-2 border-emerald-600 pl-4 py-1">
                        <div>
                            <div class="font-semibold text-[#0b192c]">{{ $item['stage'] }}</div>
                            <div class="text-xs text-slate-400">{{ $item['date'] }}</div>
                            @if(! empty($item['note']))<p class="text-xs text-slate-600 mt-0.5">{{ $item['note'] }}</p>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
