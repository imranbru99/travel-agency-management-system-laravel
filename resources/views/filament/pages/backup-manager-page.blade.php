<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section heading="System Backups" description="Scheduled daily backups run automatically at 02:30 Asia/Dhaka via Laravel Scheduler.">
            @if(auth()->user()?->can('backups.create'))
                <div class="mb-4">
                    <x-filament::button wire:click="createBackupNow" icon="heroicon-o-plus">Create Backup Snapshot Now</x-filament::button>
                </div>
            @endif

            <table class="w-full text-sm">
                <thead><tr class="border-b text-left text-xs text-gray-500"><th class="py-2">Archive File</th><th>Size (KB)</th><th>Created At</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($this->backups as $b)
                        <tr>
                            <td class="py-2 font-mono text-xs">{{ $b['name'] }}</td>
                            <td class="py-2">{{ $b['size_kb'] }} KB</td>
                            <td class="py-2 text-xs">{{ $b['modified'] }}</td>
                            <td class="py-2 text-right space-x-2">
                                <a href="{{ route('backups.download', $b['name']) }}" class="text-emerald-600 font-semibold text-xs hover:underline">Download</a>
                                @if(auth()->user()?->can('backups.delete'))
                                    <button type="button" wire:click="deleteBackup('{{ $b['name'] }}')" wire:confirm="Delete this backup archive?" class="text-rose-600 text-xs hover:underline">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-xs text-gray-400">No backup archives yet. Click "Create Backup Snapshot Now".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-filament::section>

        <x-filament::section heading="Restore Instructions (Production MySQL 8 & Files)">
            <ol class="list-decimal list-inside text-xs space-y-1.5 text-gray-600 dark:text-gray-300">
                <li>Enable maintenance mode: <code>php artisan down</code></li>
                <li>Download and extract the latest backup archive from <code>storage/app/backups/</code>.</li>
                <li>For MySQL 8 production: <code>mysql -u USER -p DATABASE &lt; db-dumps/mysql-database.sql</code> (or replace <code>database/database.sqlite</code> for SQLite).</li>
                <li>Restore <code>storage/app/private_vault</code> and <code>storage/app/public</code> if migrating servers.</li>
                <li>Clear caches & bring app back online: <code>php artisan optimize:clear &amp;&amp; php artisan up</code></li>
            </ol>
        </x-filament::section>
    </div>
</x-filament-panels::page>
