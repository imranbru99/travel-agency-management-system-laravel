<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $quotation->quote_number }} — {{ $settings->companyName() }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 text-white p-8 flex flex-wrap justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold">{{ $settings->companyName() }}</p>
                <h1 class="text-2xl font-bold mt-1">{{ $quotation->title }}</h1>
                <p class="text-sm text-slate-300 mt-1">{{ $quotation->quote_number }} &middot; {{ $quotation->quote_date->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                    {{ $quotation->status->label() }}
                </span>
                @if($quotation->valid_until)
                    <p class="text-xs text-slate-400 mt-2">Valid until {{ $quotation->valid_until->format('d M Y') }}</p>
                @endif
            </div>
        </div>

        <div class="p-8 space-y-6">
            <div class="flex flex-wrap justify-between gap-4 text-sm bg-slate-50 rounded-xl p-4">
                <div>
                    <p class="text-slate-500 text-xs uppercase">Prepared For</p>
                    <p class="font-semibold">{{ $quotation->customer?->name ?? $quotation->lead?->name }}</p>
                    <p class="text-slate-600">{{ $quotation->customer?->phone ?? $quotation->lead?->phone }}</p>
                </div>
                <div class="text-right">
                    <p class="text-slate-500 text-xs uppercase">Consultant</p>
                    <p class="font-semibold">{{ $quotation->assignedStaff?->name ?? $settings->companyName() }}</p>
                    <p class="text-slate-600">{{ $settings->get('company_phone') }}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-slate-500">
                            <th class="py-2">Service</th>
                            <th class="py-2">Description</th>
                            <th class="py-2 text-right">Qty</th>
                            <th class="py-2 text-right">Price</th>
                            <th class="py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($quotation->items as $item)
                            <tr>
                                <td class="py-3 font-medium">{{ ucfirst(str_replace('_', ' ', $item->service_type)) }}</td>
                                <td class="py-3">{{ $item->description }}</td>
                                <td class="py-3 text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                                <td class="py-3 text-right">{{ \App\Modules\System\Support\Money::format($item->unit_price, $quotation->currency) }}</td>
                                <td class="py-3 text-right font-semibold">{{ \App\Modules\System\Support\Money::format($item->total_price, $quotation->currency) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 pt-4 flex justify-end">
                <div class="w-full max-w-xs space-y-2 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>{{ \App\Modules\System\Support\Money::format($quotation->subtotal, $quotation->currency) }}</span></div>
                    @if((float) $quotation->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700"><span>Discount</span><span>-{{ \App\Modules\System\Support\Money::format($quotation->discount_amount, $quotation->currency) }}</span></div>
                    @endif
                    @if((float) $quotation->tax_amount > 0)
                        <div class="flex justify-between"><span>Tax</span><span>{{ \App\Modules\System\Support\Money::format($quotation->tax_amount, $quotation->currency) }}</span></div>
                    @endif
                    <div class="flex justify-between text-lg font-bold text-emerald-800 border-t pt-2">
                        <span>Total</span>
                        <span>{{ \App\Modules\System\Support\Money::format($quotation->total_amount, $quotation->currency) }}</span>
                    </div>
                </div>
            </div>

            @if($quotation->terms)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-900 whitespace-pre-line">
                    <strong class="block mb-1">Terms & Conditions</strong>
                    {{ $quotation->terms }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>
