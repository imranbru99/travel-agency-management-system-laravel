<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 overflow-x-auto pb-4">
        @foreach(\App\Modules\Leads\Enums\LeadStatus::cases() as $status)
            @php $cards = $this->columns[$status->value] ?? collect(); @endphp
            <div class="bg-gray-50 dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-xl p-3 flex flex-col min-h-[26rem]">
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-200 dark:border-gray-800">
                    <span class="font-semibold text-sm">{{ $status->label() }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 dark:bg-gray-800 font-bold">{{ $cards->count() }}</span>
                </div>

                <div class="space-y-2.5 flex-1">
                    @forelse($cards as $lead)
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-3 shadow-sm space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <a href="{{ \App\Filament\Resources\LeadResource::getUrl('edit', ['record' => $lead]) }}"
                                   class="font-semibold text-sm text-emerald-700 dark:text-emerald-400 hover:underline">
                                    {{ $lead->name }}
                                </a>
                                <span class="text-[10px] uppercase font-mono text-gray-500">{{ $lead->lead_code }}</span>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-300">{{ $lead->phone }}</p>
                            <div class="flex flex-wrap gap-1 text-[11px]">
                                <span class="px-1.5 py-0.5 rounded bg-sky-100 dark:bg-sky-900/50 text-sky-800 dark:text-sky-200">{{ ucfirst(str_replace('_', ' ', $lead->interested_service)) }}</span>
                                @if($lead->destination)
                                    <span class="px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-200">{{ $lead->destination }}</span>
                                @endif
                            </div>
                            @if($lead->budget)
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-200">{{ \App\Modules\System\Support\Money::format($lead->budget, $lead->currency) }}</p>
                            @endif

                            <div class="pt-2 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between gap-1">
                                <select wire:change="moveLead({{ $lead->id }}, $event.target.value)"
                                        class="text-xs rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900 py-1 px-1.5 w-full">
                                    @foreach(\App\Modules\Leads\Enums\LeadStatus::cases() as $opt)
                                        <option value="{{ $opt->value }}" @selected($lead->status === $opt)>{{ $opt->label() }}</option>
                                    @endforeach
                                </select>
                                @if($lead->converted_customer_id === null && $status !== \App\Modules\Leads\Enums\LeadStatus::LOST)
                                    <button type="button" wire:click="convertLead({{ $lead->id }})"
                                            class="shrink-0 text-xs px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white font-medium">
                                        Convert
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-6">No leads</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
