<x-filament-panels::page>
    @php $d = $this->reportData; @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4 bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">From Date</label>
                    <input type="date" wire:model.live="fromDate" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">To Date</label>
                    <input type="date" wire:model.live="toDate" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-sm">
                </div>
            </div>
            <div class="flex flex-wrap gap-2 text-xs">
                @foreach(['service-profit' => 'Service Profit', 'customer-aging' => 'Customer Aging', 'supplier-payables' => 'Supplier Payables', 'trial-balance' => 'Trial Balance', 'umrah-pnl' => 'Umrah P&L'] as $slug => $label)
                    <a href="{{ route('reports.export', [$slug, 'pdf', 'from' => $fromDate, 'to' => $toDate]) }}" target="_blank"
                       class="px-2.5 py-1.5 rounded-lg bg-slate-800 text-white hover:bg-slate-700">{{ $label }} PDF</a>
                    <a href="{{ route('reports.export', [$slug, 'csv', 'from' => $fromDate, 'to' => $toDate]) }}"
                       class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-500">CSV</a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-xs text-gray-500">Total Sales</div>
                <div class="text-xl font-bold mt-1">{{ \App\Modules\System\Support\Money::format($d['summary']['sales']) }}</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-xs text-gray-500">Total Collection</div>
                <div class="text-xl font-bold text-emerald-600 mt-1">{{ \App\Modules\System\Support\Money::format($d['summary']['collection']) }}</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-xs text-gray-500">Receivable Dues</div>
                <div class="text-xl font-bold text-amber-600 mt-1">{{ \App\Modules\System\Support\Money::format($d['summary']['dues']) }}</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-xs text-gray-500">Operating Expenses</div>
                <div class="text-xl font-bold text-rose-600 mt-1">{{ \App\Modules\System\Support\Money::format($d['summary']['expenses']) }}</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-xs text-gray-500">Net Profit (Ledger)</div>
                <div class="text-xl font-bold text-emerald-700 mt-1">{{ \App\Modules\System\Support\Money::format($d['income']['net_profit']) }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-filament::section heading="Service-Wise Revenue & Profit">
                <table class="w-full text-sm">
                    <thead><tr class="text-left border-b text-xs text-gray-500"><th class="py-2">Service</th><th>Count</th><th class="text-right">Revenue</th><th class="text-right">Cost</th><th class="text-right">Profit</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($d['services'] as $row)
                            <tr>
                                <td class="py-2 font-medium">{{ ucfirst(str_replace('_', ' ', $row['service'])) }}</td>
                                <td class="py-2">{{ $row['count'] }}</td>
                                <td class="py-2 text-right">{{ \App\Modules\System\Support\Money::format($row['revenue']) }}</td>
                                <td class="py-2 text-right">{{ \App\Modules\System\Support\Money::format($row['cost']) }}</td>
                                <td class="py-2 text-right font-semibold text-emerald-600">{{ \App\Modules\System\Support\Money::format($row['profit']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::section>

            <x-filament::section heading="Income Statement & Balance Sheet">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="space-y-1.5">
                        <div class="font-bold text-xs uppercase text-gray-500">Income Statement</div>
                        <div class="flex justify-between"><span>Total Income</span><span>{{ \App\Modules\System\Support\Money::format($d['income']['income']) }}</span></div>
                        <div class="flex justify-between"><span>Cost of Services</span><span>{{ \App\Modules\System\Support\Money::format($d['income']['cogs']) }}</span></div>
                        <div class="flex justify-between font-semibold"><span>Gross Profit</span><span>{{ \App\Modules\System\Support\Money::format($d['income']['gross_profit']) }}</span></div>
                        <div class="flex justify-between"><span>Expenses</span><span>{{ \App\Modules\System\Support\Money::format($d['income']['expenses']) }}</span></div>
                        <div class="flex justify-between font-bold text-emerald-700 border-t pt-1"><span>Net Profit</span><span>{{ \App\Modules\System\Support\Money::format($d['income']['net_profit']) }}</span></div>
                    </div>
                    <div class="space-y-1.5">
                        <div class="font-bold text-xs uppercase text-gray-500">Balance Sheet (As of {{ $toDate }})</div>
                        <div class="flex justify-between"><span>Total Assets</span><span>{{ \App\Modules\System\Support\Money::format($d['balance']['assets']) }}</span></div>
                        <div class="flex justify-between"><span>Total Liabilities</span><span>{{ \App\Modules\System\Support\Money::format($d['balance']['liabilities']) }}</span></div>
                        <div class="flex justify-between"><span>Equity</span><span>{{ \App\Modules\System\Support\Money::format($d['balance']['equity']) }}</span></div>
                        <div class="flex justify-between"><span>Retained Earnings</span><span>{{ \App\Modules\System\Support\Money::format($d['balance']['retained_earnings']) }}</span></div>
                        <div class="flex justify-between font-bold border-t pt-1"><span>Liab + Equity</span><span>{{ \App\Modules\System\Support\Money::format($d['balance']['liabilities_and_equity']) }}</span></div>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <x-filament::section heading="Trial Balance (Double-Entry Verification)">
            <table class="w-full text-sm">
                <thead><tr class="text-left border-b text-xs text-gray-500"><th class="py-2">Code</th><th>Account</th><th>Type</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($d['trial']['rows'] as $row)
                        <tr>
                            <td class="py-1.5 font-mono text-xs">{{ $row['code'] }}</td>
                            <td class="py-1.5">{{ $row['name'] }}</td>
                            <td class="py-1.5 uppercase text-xs">{{ $row['type'] }}</td>
                            <td class="py-1.5 text-right">{{ \App\Modules\System\Support\Money::format($row['debit']) }}</td>
                            <td class="py-1.5 text-right">{{ \App\Modules\System\Support\Money::format($row['credit']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="font-bold border-t-2">
                        <td colspan="3" class="py-2">Total Trial Balance</td>
                        <td class="py-2 text-right">{{ \App\Modules\System\Support\Money::format($d['trial']['total_debit']) }}</td>
                        <td class="py-2 text-right">{{ \App\Modules\System\Support\Money::format($d['trial']['total_credit']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </x-filament::section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-filament::section heading="Visa Analytics">
                <div class="grid grid-cols-3 gap-3 text-sm">
                    <div><span class="text-xs text-gray-500 block">Total Files</span><strong>{{ $d['visa']['total'] }}</strong></div>
                    <div><span class="text-xs text-gray-500 block">Approved / Rejected</span><strong>{{ $d['visa']['approved'] }} / {{ $d['visa']['rejected'] }}</strong></div>
                    <div><span class="text-xs text-gray-500 block">Approval Rate</span><strong class="text-emerald-600">{{ $d['visa']['approval_rate'] }}%</strong></div>
                    <div><span class="text-xs text-gray-500 block">Pending Beyond SLA</span><strong class="text-rose-600">{{ $d['visa']['sla_breached'] }}</strong></div>
                    <div><span class="text-xs text-gray-500 block">Visa Net Profit</span><strong>{{ \App\Modules\System\Support\Money::format($d['visa']['total_profit']) }}</strong></div>
                </div>
            </x-filament::section>

            <x-filament::section heading="Umrah Group P&L & Occupancy">
                <table class="w-full text-xs">
                    <thead><tr class="text-left border-b text-gray-500"><th class="py-1.5">Group</th><th>Seats</th><th class="text-right">Revenue</th><th class="text-right">Due</th><th class="text-right">Profit</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($d['umrah'] as $row)
                            <tr>
                                <td class="py-1.5 font-medium">{{ $row['group'] }}</td>
                                <td class="py-1.5">{{ $row['seats_booked'] }}/{{ $row['seats_total'] }}</td>
                                <td class="py-1.5 text-right">{{ \App\Modules\System\Support\Money::format($row['revenue']) }}</td>
                                <td class="py-1.5 text-right text-amber-600">{{ \App\Modules\System\Support\Money::format($row['due']) }}</td>
                                <td class="py-1.5 text-right text-emerald-600 font-semibold">{{ \App\Modules\System\Support\Money::format($row['profit']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
