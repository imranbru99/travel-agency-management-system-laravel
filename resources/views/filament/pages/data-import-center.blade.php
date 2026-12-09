<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section heading="Download Excel / CSV Import Templates" description="Download a template, fill your legacy Excel data, and test with Dry-Run Validation before importing.">
            <div class="flex flex-wrap gap-2">
                @foreach(['customers' => 'Customers', 'visa_files' => 'Visa Files', 'umrah_passengers' => 'Umrah Passengers', 'supplier_balances' => 'Supplier Opening Balances'] as $type => $label)
                    <a href="{{ route('imports.template', $type) }}" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700">
                        Download {{ $label }} CSV
                    </a>
                @endforeach
            </div>
        </x-filament::section>

        <x-filament::section heading="Upload & Import Spreadsheet">
            <form wire:submit="runImport" class="space-y-4 max-w-2xl">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Import Target</label>
                        <select wire:model="importType" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-sm">
                            <option value="customers">Customers</option>
                            <option value="visa_files">Visa Files</option>
                            <option value="umrah_passengers">Umrah Passengers</option>
                            <option value="supplier_balances">Supplier Opening Balances</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Spreadsheet File (.csv / .xlsx)</label>
                        <input type="file" wire:model="file" class="w-full text-sm">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="dryRun" class="rounded border-gray-300">
                    <span><strong>Dry-Run Validation Only</strong> (Validate rows & report errors without saving to database)</span>
                </label>

                <x-filament::button type="submit">
                    {{ $dryRun ? 'Run Validation Check' : 'Execute Live Import' }}
                </x-filament::button>
            </form>

            @if($lastJob && ! empty($lastJob->error_report))
                <div class="mt-6 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-4 space-y-2">
                    <div class="font-bold text-sm text-rose-800 dark:text-rose-200">Validation Error Report ({{ $lastJob->failed_rows }} rows failed)</div>
                    <ul class="text-xs text-rose-700 dark:text-rose-300 space-y-1">
                        @foreach($lastJob->error_report as $err)
                            <li><strong>Row {{ $err['row'] }}:</strong> {{ $err['error'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-filament::section>

        <x-filament::section heading="Import History">
            <table class="w-full text-sm">
                <thead><tr class="border-b text-left text-xs text-gray-500"><th class="py-2">Date</th><th>Type</th><th>File</th><th>Mode</th><th>Total</th><th>Imported</th><th>Failed</th><th>Status</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($this->recentJobs as $job)
                        <tr>
                            <td class="py-2 text-xs">{{ $job->created_at?->format('d M Y H:i') }}</td>
                            <td class="py-2 uppercase text-xs font-semibold">{{ $job->import_type }}</td>
                            <td class="py-2 text-xs">{{ $job->filename }}</td>
                            <td class="py-2 text-xs">{{ $job->is_dry_run ? 'Dry Run' : 'Live' }}</td>
                            <td class="py-2">{{ $job->total_rows }}</td>
                            <td class="py-2 text-emerald-600 font-semibold">{{ $job->imported_rows }}</td>
                            <td class="py-2 text-rose-600">{{ $job->failed_rows }}</td>
                            <td class="py-2 text-xs uppercase">{{ $job->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-filament::section>
    </div>
</x-filament-panels::page>
