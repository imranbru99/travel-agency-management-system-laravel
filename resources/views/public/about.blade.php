@extends('layouts.public')
@section('title', 'About Us — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 max-w-3xl">
        <span class="text-xs uppercase tracking-widest text-amber-400 font-bold">Our Heritage</span>
        <h1 class="font-display text-4xl sm:text-5xl font-bold mt-2">Serving Bangladeshi Travelers With Integrity Since 2011</h1>
        <p class="text-slate-300 mt-4 leading-relaxed">Headquartered in Gulshan-2, Dhaka, {{ $appSettings->companyName() }} combines spiritual hospitality for Umrah pilgrims with precision global visa advisory and bespoke international holidays.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-8">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Our Mission</h2>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">To deliver stress-free, transparent, and Sharia-conscious travel experiences backed by accountable documentation, verified hotel partners, and real-time digital tracking.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-8">
            <h2 class="font-display text-2xl font-bold text-[#0b192c]">Licenses & Accreditations</h2>
            <ul class="mt-3 space-y-2 text-sm text-slate-700">
                <li><strong>ATAB Registration:</strong> {{ $appSettings->get('license_atab') }}</li>
                <li><strong>HAAB Membership:</strong> {{ $appSettings->get('license_haab') }}</li>
                <li><strong>Civil Aviation License:</strong> {{ $appSettings->get('license_toab') }}</li>
                <li><strong>Government TIN/BIN:</strong> {{ $appSettings->get('company_tin_bin') }}</li>
            </ul>
        </div>
    </div>

    <div>
        <h2 class="font-display text-3xl font-bold text-[#0b192c] mb-8">Leadership & Specialist Desk</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Md. Rafiqul Islam', 'Managing Director', '20+ years in Hajj, Umrah & corporate aviation'],
                ['Tanvir Ahmed', 'Head of Operations', 'Oversees supplier contracts & quality SLAs'],
                ['Hafez Abdullah Al-Mamun', 'Lead Umrah Officer & Muallim', '240+ guided Makkah & Madinah groups'],
                ['Mahmudul Hasan', 'Senior Visa Consultant', 'Specialist in Schengen, UK, USA & Asian visas'],
            ] as [$name, $role, $bio])
                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-2">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 font-display font-bold flex items-center justify-center">{{ substr($name, 0, 2) }}</div>
                    <h3 class="font-bold text-[#0b192c]">{{ $name }}</h3>
                    <div class="text-xs font-semibold text-emerald-700">{{ $role }}</div>
                    <p class="text-xs text-slate-500">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
