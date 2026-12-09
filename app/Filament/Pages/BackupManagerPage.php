<?php

namespace App\Filament\Pages;

use App\Modules\System\Services\BackupService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class BackupManagerPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Backups & Restore';

    protected static ?int $navigationSort = 19;

    protected static string $view = 'filament.pages.backup-manager-page';

    public static function canAccess(): bool
    {
        return Auth::user()?->can('backups.view') ?? false;
    }

    /**
     * @return list<array{name: string, size_kb: float, modified: string}>
     */
    public function getBackupsProperty(): array
    {
        return app(BackupService::class)->listBackups();
    }

    public function createBackupNow(BackupService $service): void
    {
        abort_unless(Auth::user()?->can('backups.create') ?? false, 403);
        $file = $service->createBackup();
        Notification::make()->title("Backup created: {$file}")->success()->send();
    }

    public function deleteBackup(string $filename, BackupService $service): void
    {
        abort_unless(Auth::user()?->can('backups.delete') ?? false, 403);
        $service->deleteBackup($filename);
        Notification::make()->title("Deleted backup {$filename}")->warning()->send();
    }
}
