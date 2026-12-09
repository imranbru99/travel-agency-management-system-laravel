<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->invoice_number }} — {{ $settings->companyName() }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 text-white p-8 flex flex-wrap justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold">{{ $settings->companyName() }}</p>
                <h1 class="text-2xl font-bold mt-1">Invoice {{ $invoice->invoice_number }}</h1>
                <p class="text-sm text-slate-300 mt-1">Date: {{ $invoice->invoice_date->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                    {{ $invoice->status->label() }}
                </span>
                <p class="text-xl font-bold mt-2">{{ \App\Modules\System\Support\Money::format($invoice->due_amount, $invoice->currency) }} due</p>
            </div>
        </div>
        <div class="p-8 space-y-6">
            <div class="text-sm">
                <p class="text-xs uppercase text-slate-500">Billed To</p>
                <p class="font-semibold">{{ $invoice->customer->name }}</p>
                <p class="text-slate-600">{{ $invoice->customer->phone }}</p>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left text-slate-500">
                        <th class="py-2">Description</th>
                        <th class="py-2 text-right">Qty</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="py-3">{{ $item->description }}</td>
                            <td class="py-3 text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                            <td class="py-3 text-right font-semibold">{{ \App\Modules\System\Support\Money::format($item->total_price, $invoice->currency) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs text-emerald-900 whitespace-pre-line">
                <strong class="block mb-1">Payment Instructions</strong>
                {{ $settings->get('manual_payment_instructions') }}
            </div>
        </div>
    </div>
</body>
</html>
