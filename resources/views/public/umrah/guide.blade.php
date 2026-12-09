@extends('layouts.public')
@section('title', 'Umrah Guide & Visa Checklist — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl font-bold">Complete Umrah Guide & Visa Requirements</h1>
        <p class="text-slate-300 mt-2 text-sm max-w-2xl">Step-by-step preparation checklist for Bangladeshi pilgrims travelling to Makkah & Madinah.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-4">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Umrah Visa Requirements (Bangladesh)</h2>
            <ul class="space-y-2 text-sm text-slate-700">
                <li>✓ Machine Readable / E-Passport valid for at least 6 months from departure date.</li>
                <li>✓ Two recent passport-size photographs (white background).</li>
                <li>✓ Meningitis (ACYW135) & seasonal vaccination certificate.</li>
                <li>✓ National ID (NID) or Birth Certificate for children travelling with parents.</li>
                <li>✓ Confirmed return flight & Saudi hotel reservation (arranged by our desk).</li>
            </ul>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-8 space-y-4">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Four Pillars of Performing Umrah</h2>
            <ol class="list-decimal list-inside space-y-2 text-sm text-slate-700">
                <li><strong>Ihram & Intention (Niyyah)</strong> before crossing the Miqat (Yalamlam / Dhul Hulayfah).</li>
                <li><strong>Tawaf</strong> — 7 counter-clockwise circuits around the Holy Kaaba + 2 Rakaat at Maqam Ibrahim.</li>
                <li><strong>Sa'i</strong> — 7 laps between Safa and Marwah hills.</li>
                <li><strong>Halq or Taqsir</strong> — shaving or trimming hair to exit the state of Ihram.</li>
            </ol>
        </div>
    </div>
    <div>
        @include('public.partials.inquiry-form', ['service' => 'umrah', 'destination' => 'Umrah Visa & Package Guidance', 'heading' => 'Talk to Our Umrah Muallim'])
    </div>
</section>
@endsection
