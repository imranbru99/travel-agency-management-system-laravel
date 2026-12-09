@extends('layouts.public')
@section('title', 'Contact Us — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Contact Our Dhaka Travel Desk</h1>
        <p class="text-slate-300 mt-2 text-sm">Visit us in Gulshan-2 or reach our consultants by phone, WhatsApp, or email.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-2 gap-10">
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-4 text-sm">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Head Office (Gulshan-2, Dhaka)</h2>
            <p><strong>Address:</strong> {{ $appSettings->get('company_address') }}</p>
            <p><strong>Phone:</strong> <a href="tel:{{ $appSettings->get('company_phone') }}" class="text-emerald-700 font-semibold">{{ $appSettings->get('company_phone') }}</a></p>
            <p><strong>WhatsApp:</strong> <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', (string) $appSettings->get('company_whatsapp')) }}" target="_blank" rel="noopener" class="text-emerald-700 font-semibold">{{ $appSettings->get('company_whatsapp') }}</a></p>
            <p><strong>Email:</strong> {{ $appSettings->get('company_email') }}</p>
            <p><strong>Working Hours:</strong> {{ $appSettings->get('company_working_hours') }}</p>
        </div>

        <div class="rounded-2xl overflow-hidden border border-slate-200 h-72 bg-slate-100">
            <iframe title="Gulshan-2 Office Map" src="{{ $appSettings->get('google_maps_embed') }}" class="w-full h-full border-0" loading="lazy"></iframe>
        </div>
    </div>

    <div>
        @include('public.partials.inquiry-form', ['service' => 'other', 'heading' => 'Send Us a Message'])
    </div>
</section>
@endsection
