<x-filament-panels::page>
    <div class="space-y-6" x-data="{ draggedId: null }">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="flex flex-wrap items-center gap-3">
                <select wire:model.live="selectedGroupId" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-sm">
                    @foreach($this->groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->group_code }})</option>
                    @endforeach
                </select>
                <div class="inline-flex rounded-lg border border-gray-300 dark:border-gray-700 overflow-hidden text-xs font-semibold">
                    <button type="button" wire:click="$set('city', 'makkah')"
                            class="px-3 py-2 {{ $city === 'makkah' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800' }}">
                        Makkah Rooms
                    </button>
                    <button type="button" wire:click="$set('city', 'madinah')"
                            class="px-3 py-2 {{ $city === 'madinah' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800' }}">
                        Madinah Rooms
                    </button>
                </div>
            </div>

            @if($selectedGroupId)
                <div class="flex gap-2">
                    <a href="{{ route('umrah.group.rooming.pdf', $selectedGroupId) }}" target="_blank"
                       class="px-3 py-2 text-xs font-semibold rounded-lg bg-slate-800 text-white hover:bg-slate-700">
                        Print Rooming PDF
                    </a>
                    <a href="{{ route('umrah.group.rooming.csv', $selectedGroupId) }}"
                       class="px-3 py-2 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-500">
                        Export Hotel CSV
                    </a>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 dark:bg-gray-900/60 border border-gray-200 dark:border-gray-800 rounded-xl p-4 space-y-3">
                <h3 class="font-bold text-sm">Unassigned Pilgrims ({{ $this->unassignedPassengers->count() }})</h3>
                <p class="text-xs text-gray-500">Drag a pilgrim into a room card or pick a room below.</p>
                <div class="space-y-2">
                    @forelse($this->unassignedPassengers as $pax)
                        <div draggable="true" x-on:dragstart="draggedId = {{ $pax->id }}"
                             class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-3 cursor-grab space-y-1">
                            <div class="font-semibold text-sm">{{ $pax->customer->name }}</div>
                            <div class="text-xs text-gray-500">{{ ucfirst($pax->gender) }} · {{ ucfirst($pax->sharing_type) }}</div>
                            <select wire:change="assignToRoom({{ $pax->id }}, $event.target.value)"
                                    class="mt-1 w-full text-xs rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                                <option value="">Assign room...</option>
                                @foreach($this->rooms as $room)
                                    <option value="{{ $room->id }}">Rm {{ $room->room_number }} ({{ ucfirst($room->gender_rule) }})</option>
                                @endforeach
                            </select>
                        </div>
                    @empty
                        <p class="text-xs text-emerald-600 font-medium">All active pilgrims assigned!</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($this->rooms as $room)
                    @php $occupants = $city === 'madinah' ? $room->madinahPassengers : $room->makkahPassengers; @endphp
                    <div x-on:dragover.prevent
                         x-on:drop.prevent="if (draggedId) { $wire.assignToRoom(draggedId, {{ $room->id }}); draggedId = null; }"
                         class="bg-white dark:bg-gray-900 border-2 border-dashed border-gray-200 dark:border-gray-700 hover:border-emerald-500 rounded-xl p-4 space-y-3 transition">
                        <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-2">
                            <div>
                                <div class="font-bold text-sm">Room {{ $room->room_number }}</div>
                                <div class="text-xs text-gray-500">{{ ucfirst($room->sharing_type) }} · {{ ucfirst($room->gender_rule) }}</div>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full {{ $occupants->count() >= $room->capacity ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $occupants->count() }} / {{ $room->capacity }}
                            </span>
                        </div>
                        <div class="space-y-1.5">
                            @forelse($occupants as $occ)
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-800 px-2.5 py-2 rounded-lg text-xs">
                                    <div>
                                        <span class="font-semibold">{{ $occ->customer->name }}</span>
                                        <span class="text-gray-500 ml-1">({{ ucfirst($occ->gender) }})</span>
                                    </div>
                                    <button type="button" wire:click="unassignPassenger({{ $occ->id }})" class="text-rose-500 hover:underline">Remove</button>
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 italic py-4 text-center">Drop pilgrim here</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-filament-panels::page>
