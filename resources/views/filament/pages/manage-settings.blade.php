<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        @if(auth()->user()?->can('settings.edit'))
            <div class="flex justify-end">
                <x-filament::button type="submit" size="lg">
                    {{ __('app.save_changes') }}
                </x-filament::button>
            </div>
        @endif
    </form>
</x-filament-panels::page>
