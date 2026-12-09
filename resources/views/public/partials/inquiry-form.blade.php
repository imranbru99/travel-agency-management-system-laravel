@props([
    'service' => 'visa',
    'destination' => '',
    'heading' => 'Request a Free Consultation & Quote',
    'buttonText' => null,
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-6 sm:p-8">
    <h3 class="font-display text-xl font-bold text-[#0b192c]">{{ $heading }}</h3>
    <p class="text-sm text-slate-500 mt-1">Our Gulshan-2 Dhaka specialists respond within 30 minutes during business hours.</p>

    <form method="POST" action="{{ route('public.inquiry.submit') }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="interested_service" value="{{ $service }}">
        {{-- Honeypot field for bot protection --}}
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / WhatsApp *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+880 17XX-XXXXXX"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Destination / Package</label>
                <input type="text" name="destination" value="{{ old('destination', $destination) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Preferred Travel Date</label>
                <input type="date" name="travel_date" value="{{ old('travel_date') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Travelers</label>
                <input type="number" name="travelers_count" min="1" value="{{ old('travelers_count', 2) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Additional Details / Special Requirements</label>
            <textarea name="notes" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-600 focus:outline-none">{{ old('notes') }}</textarea>
        </div>

        @if($errors->any())
            <div class="text-xs text-rose-600 bg-rose-50 p-3 rounded-xl">
                {{ $errors->first() }}
            </div>
        @endif

        <button type="submit" class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm shadow-md transition">
            {{ $buttonText ?? __('app.cta.inquire_now') }}
        </button>
    </form>
</div>
