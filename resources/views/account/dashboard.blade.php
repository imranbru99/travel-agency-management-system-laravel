@extends('layouts.public')
@section('title', 'My Customer Portal — ' . $appSettings->companyName())

@section('content')
<section class="bg-[#0b192c] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-xs text-amber-300 font-semibold uppercase">Customer Portal</span>
            <h1 class="font-display text-3xl font-bold mt-1">Welcome, {{ auth()->user()->name }}</h1>
            @if($customer)<p class="text-xs text-slate-300">Client ID: {{ $customer->customer_code }} · {{ $customer->phone }}</p>@endif
        </div>
        <form method="POST" action="{{ route('account.logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold">Sign Out</button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8" x-data="{ tab: 'bookings' }">
    @if(session('portal_success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 p-4 text-sm">{{ session('portal_success') }}</div>
    @endif

    <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3">
        @foreach(['bookings' => 'My Bookings & Files', 'invoices' => 'Invoices & Payments', 'documents' => 'My Documents', 'support' => 'Support Tickets', 'profile' => 'Profile & Privacy'] as $k => $lbl)
            <button type="button" @click="tab = '{{ $k }}'"
                    :class="tab === '{{ $k }}' ? 'bg-[#0b192c] text-amber-300' : 'bg-white border border-slate-200 text-slate-700'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition">
                {{ $lbl }}
            </button>
        @endforeach
    </div>

    {{-- Bookings Tab --}}
    <div x-show="tab === 'bookings'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Visa Applications ({{ $visaFiles->count() }})</h2>
            @forelse($visaFiles as $vf)
                <div class="p-4 rounded-xl bg-slate-50 border flex items-center justify-between gap-3 text-sm">
                    <div>
                        <div class="font-bold">{{ $vf->file_number }} — {{ $vf->country->name }} ({{ $vf->visaType->name }})</div>
                        <div class="text-xs text-slate-500">Status: <strong class="text-emerald-700">{{ $vf->status->label() }}</strong> · Checklist {{ $vf->completion_percent }}%</div>
                    </div>
                    <a href="{{ route('visa.pdf', [$vf, 'status-slip']) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[#0b192c] text-white text-xs font-semibold">Status Slip</a>
                </div>
            @empty
                <p class="text-xs text-slate-500">No visa applications yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Umrah Registrations ({{ $umrahTrips->count() }})</h2>
            @forelse($umrahTrips as $u)
                <div class="p-4 rounded-xl bg-slate-50 border flex items-center justify-between gap-3 text-sm">
                    <div>
                        <div class="font-bold">{{ $u->passenger_code }} — {{ $u->group->package->name }}</div>
                        <div class="text-xs text-slate-500">Departure: {{ $u->group->departure_date->format('d M Y') }} · Due: {{ \App\Modules\System\Support\Money::format($u->due_amount) }}</div>
                    </div>
                    <a href="{{ route('umrah.passenger.id-card', $u) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold">Pilgrim ID</a>
                </div>
            @empty
                <p class="text-xs text-slate-500">No Umrah registrations yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Tour Bookings ({{ $tourBookings->count() }})</h2>
            @forelse($tourBookings as $tb)
                <div class="p-4 rounded-xl bg-slate-50 border flex items-center justify-between text-sm">
                    <div><div class="font-bold">{{ $tb->booking_code }} — {{ $tb->package->title }}</div><div class="text-xs text-slate-500">{{ $tb->travel_date->format('d M Y') }}</div></div>
                    <a href="{{ route('tours.booking.voucher', $tb) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[#0b192c] text-white text-xs font-semibold">Itinerary PDF</a>
                </div>
            @empty
                <p class="text-xs text-slate-500">No tour bookings yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Hotel Vouchers ({{ $hotelBookings->count() }})</h2>
            @forelse($hotelBookings as $hb)
                <div class="p-4 rounded-xl bg-slate-50 border flex items-center justify-between text-sm">
                    <div><div class="font-bold">{{ $hb->booking_code }} — {{ $hb->hotel->name }}</div><div class="text-xs text-slate-500">{{ $hb->check_in?->format('d M Y') }} ({{ $hb->nights }}N)</div></div>
                    @if($hb->voucher)
                        <a href="{{ route('hotels.voucher.pdf', $hb->voucher) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold">Voucher PDF</a>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-500">No hotel bookings yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Invoices & Payments Tab --}}
    <div x-show="tab === 'invoices'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Invoices & Receipts</h2>
            <div class="space-y-2">
                @foreach($invoices as $inv)
                    <div class="p-4 rounded-xl bg-slate-50 border flex flex-wrap justify-between items-center gap-3 text-sm">
                        <div>
                            <div class="font-bold">{{ $inv->invoice_number }} ({{ ucfirst($inv->service_type) }})</div>
                            <div class="text-xs text-slate-500">Total: {{ \App\Modules\System\Support\Money::format($inv->total_amount, $inv->currency) }} · Due: <strong>{{ \App\Modules\System\Support\Money::format($inv->due_amount, $inv->currency) }}</strong></div>
                        </div>
                        <a href="{{ route('invoices.pdf', $inv) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[#0b192c] text-white text-xs font-semibold">Invoice PDF</a>
                    </div>
                @endforeach
            </div>
            @if($receipts->isNotEmpty())
                <h3 class="font-bold text-sm pt-2">Money Receipts</h3>
                @foreach($receipts as $rc)
                    <div class="p-3 rounded-xl bg-emerald-50/50 border border-emerald-200 flex justify-between items-center text-xs">
                        <span><strong>{{ $rc->receipt_number }}</strong> · {{ \App\Modules\System\Support\Money::format($rc->amount, $rc->currency) }} ({{ $rc->payment_method->label() }})</span>
                        <a href="{{ route('receipts.pdf', $rc) }}" target="_blank" class="text-emerald-800 font-semibold underline">Download PDF</a>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-[#0b192c]">Submit Payment Proof</h2>
            <div class="text-xs bg-amber-50 border border-amber-200 rounded-xl p-3 whitespace-pre-line text-amber-900">{{ $appSettings->get('manual_payment_instructions') }}</div>
            <form method="POST" action="{{ route('account.payment.submit') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <select name="invoice_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">General Advance / Account</option>
                    @foreach($invoices as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->invoice_number }} (Due: {{ $inv->due_amount }})</option>
                    @endforeach
                </select>
                <select name="gateway" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="manual_bkash">bKash Merchant</option>
                    <option value="manual_nagad">Nagad Merchant</option>
                    <option value="manual_bank">Bank Transfer</option>
                </select>
                <input type="number" step="0.01" name="amount" required placeholder="Amount Paid (BDT)" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <input type="text" name="reference_no" required placeholder="TrxID / Bank Ref *" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <input type="file" name="proof" class="w-full text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 text-white font-semibold text-xs">Upload Payment Proof</button>
            </form>
        </div>
    </div>

    {{-- Documents Tab --}}
    <div x-show="tab === 'documents'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
        <h2 class="font-display text-xl font-bold text-[#0b192c]">My Vault Documents (Signed Downloads)</h2>
        @forelse($documents as $doc)
            <div class="p-4 rounded-xl bg-slate-50 border flex justify-between items-center text-sm">
                <div><div class="font-bold">{{ $doc->title }}</div><div class="text-xs text-slate-500">{{ $doc->type->label() }}</div></div>
                <a href="{{ $doc->signedDownloadUrl() }}" class="px-3 py-1.5 rounded-lg bg-[#0b192c] text-white text-xs font-semibold">Download</a>
            </div>
        @empty
            <p class="text-xs text-slate-500">No documents uploaded to your vault yet.</p>
        @endforelse
    </div>

    {{-- Support Tab --}}
    <div x-show="tab === 'support'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">My Support Tickets</h2>
            @forelse($tickets as $t)
                <div class="p-4 rounded-xl bg-slate-50 border space-y-1 text-sm">
                    <div class="flex justify-between"><strong>{{ $t->subject }}</strong><span class="text-xs uppercase font-bold text-emerald-700">{{ $t->status }}</span></div>
                    <p class="text-xs text-slate-600">{{ $t->message }}</p>
                    @if($t->admin_reply)<div class="mt-2 p-2.5 rounded-lg bg-emerald-50 text-xs text-emerald-900"><strong>Staff Reply:</strong> {{ $t->admin_reply }}</div>@endif
                </div>
            @empty
                <p class="text-xs text-slate-500">No tickets opened yet.</p>
            @endforelse
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Open New Support Ticket</h2>
            <form method="POST" action="{{ route('account.tickets.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="subject" required placeholder="Subject" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <textarea name="message" rows="4" required placeholder="How can our Dhaka desk assist you?" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"></textarea>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 text-white font-semibold text-sm">Send Message</button>
            </form>
        </div>
    </div>

    {{-- Profile & GDPR Tab --}}
    <div x-show="tab === 'profile'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Profile Details</h2>
            <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <input type="tel" name="phone" value="{{ auth()->user()->phone ?? $customer?->phone }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <textarea name="address" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ $customer?->address }}</textarea>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0b192c] text-white font-semibold text-sm">Update Profile</button>
            </form>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-[#0b192c]">Privacy & GDPR Controls</h2>
            <p class="text-xs text-slate-600">Download a copy of your personal data or request account erasure review.</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('account.gdpr.export') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold">Export My Data (JSON)</a>
                <form method="POST" action="{{ route('account.gdpr.delete') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold">Request Data Deletion</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
