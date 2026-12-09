<x-filament-panels::page>
    @php $supplier = $this->supplier; @endphp
    @if($supplier)
        <div class="space-y-6">
            <x-filament::section heading="{{ $supplier->name }} ({{ $supplier->supplier_code }})" description="Read-only statement of bills & payments">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800">
                        <div class="text-xs text-gray-500">Opening Balance</div>
                        <div class="text-lg font-bold">{{ \App\Modules\System\Support\Money::format($supplier->opening_balance, $supplier->currency) }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800">
                        <div class="text-xs text-gray-500">Total Bills</div>
                        <div class="text-lg font-bold">{{ $supplier->bills->count() }}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40">
                        <div class="text-xs text-gray-500">Current Payable Balance</div>
                        <div class="text-lg font-bold text-emerald-700 dark:text-emerald-300">{{ \App\Modules\System\Support\Money::format($supplier->payableBalance(), $supplier->currency) }}</div>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section heading="Bills & Invoices">
                <table class="w-full text-sm">
                    <thead><tr class="border-b text-left text-xs text-gray-500"><th class="py-2">Bill #</th><th>Date</th><th>Ref</th><th class="text-right">Amount</th><th class="text-right">Paid</th><th class="text-right">Due</th><th>Status</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($supplier->bills as $b)
                            <tr>
                                <td class="py-2 font-mono text-xs">{{ $b->bill_number }}</td>
                                <td class="py-2">{{ $b->bill_date->format('d M Y') }}</td>
                                <td class="py-2">{{ $b->reference_no ?? '—' }}</td>
                                <td class="py-2 text-right">{{ \App\Modules\System\Support\Money::format($b->amount, $b->currency) }}</td>
                                <td class="py-2 text-right text-emerald-600">{{ \App\Modules\System\Support\Money::format($b->paid_amount, $b->currency) }}</td>
                                <td class="py-2 text-right text-amber-600">{{ \App\Modules\System\Support\Money::format($b->due_amount, $b->currency) }}</td>
                                <td class="py-2 uppercase text-xs">{{ $b->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::section>

            <x-filament::section heading="Payments Received">
                <table class="w-full text-sm">
                    <thead><tr class="border-b text-left text-xs text-gray-500"><th class="py-2">Payment #</th><th>Date</th><th>Method</th><th>Ref</th><th class="text-right">Amount</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($supplier->payments as $p)
                            <tr>
                                <td class="py-2 font-mono text-xs">{{ $p->payment_number }}</td>
                                <td class="py-2">{{ $p->payment_date->format('d M Y') }}</td>
                                <td class="py-2 uppercase text-xs">{{ $p->payment_method }}</td>
                                <td class="py-2">{{ $p->reference_no ?? '—' }}</td>
                                <td class="py-2 text-right font-semibold text-emerald-600">{{ \App\Modules\System\Support\Money::format($p->amount, $p->currency) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::section>
        </div>
    @else
        <x-filament::section>
            <p class="text-sm text-gray-500">No supplier account is linked to your login yet.</p>
        </x-filament::section>
    @endif
</x-filament-panels::page>
