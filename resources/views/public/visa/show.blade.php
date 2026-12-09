@extends('layouts.public')
@section('title', $visa->seo_title ?: $visa->displayTitle() . ' — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-amber-300 uppercase">{{ $visa->visaType->localizedName() }} · {{ ucfirst($visa->entry_type) }} Entry</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold mt-1">{{ $visa->country->flag_emoji }} {{ $visa->displayTitle() }}</h1>
        <p class="text-sm text-slate-300 mt-2">{{ $visa->embassy_name }} · Processing: {{ $visa->processing_days_min }}–{{ $visa->processing_days_max }} working days</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Overview & Fee Breakdown</h2>
            <p class="text-sm text-slate-600 mt-2">{{ app()->getLocale() === 'bn' && filled($visa->overview_bn) ? $visa->overview_bn : $visa->overview }}</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 text-sm">
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Embassy Fee</div><div class="font-bold">{{ \App\Modules\System\Support\Money::format($visa->embassy_fee) }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Service Charge</div><div class="font-bold">{{ \App\Modules\System\Support\Money::format($visa->service_charge) }}</div></div>
                <div class="p-3 rounded-xl bg-slate-50"><div class="text-xs text-slate-500">Courier / VFS</div><div class="font-bold">{{ \App\Modules\System\Support\Money::format($visa->courier_fee) }}</div></div>
                <div class="p-3 rounded-xl bg-emerald-50"><div class="text-xs text-emerald-700">Total Package</div><div class="font-bold text-emerald-800">{{ \App\Modules\System\Support\Money::format($visa->selling_price) }}</div></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-display text-2xl font-bold text-[#0b192c] mb-4">Required Document Checklist</h2>
            <ul class="space-y-3 text-sm text-slate-700">
                @foreach($visa->checklistTemplates as $tpl)
                    <li class="flex items-start gap-3 p-3 rounded-xl bg-slate-50">
                        <span class="text-emerald-700 font-bold">✓</span>
                        <div>
                            <div class="font-semibold">{{ $tpl->title }}</div>
                            @if($tpl->description)<div class="text-xs text-slate-500">{{ $tpl->description }}</div>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        @if(! empty($visa->process_steps))
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="font-display text-xl font-bold text-[#0b192c] mb-4">Application Process</h2>
                <div class="space-y-3">
                    @foreach($visa->process_steps as $step)
                        <div class="flex gap-3 text-sm">
                            <span class="w-7 h-7 rounded-full bg-emerald-700 text-white font-bold text-xs flex items-center justify-center shrink-0">{{ $step['step'] ?? '•' }}</span>
                            <div><strong>{{ $step['title'] ?? '' }}</strong><p class="text-xs text-slate-600">{{ $step['desc'] ?? '' }}</p></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div>
        @include('public.partials.inquiry-form', [
            'service' => 'visa',
            'destination' => $visa->displayTitle(),
            'heading' => __('app.cta.check_eligibility'),
            'buttonText' => 'Submit Visa Assessment Request',
        ])
    </div>
</section>
@endsection
