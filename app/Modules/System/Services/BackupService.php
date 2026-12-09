<?php

namespace App\Modules\System\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

class BackupService
{
    public function createBackup(): string
    {
        $disk = Storage::disk('backups');
        $root = $disk->path('');
        File::ensureDirectoryExists($root);

        $filename = 'tams-backup-'.now()->format('Y-m-d_His').'.zip';
        $zipPath = $disk->path($filename);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to create backup archive.');
        }

        // Include SQLite database directly if using SQLite; otherwise dump metadata & instructions
        if (config('database.default') === 'sqlite') {
            $dbFile = (string) config('database.connections.sqlite.database');
            if (is_file($dbFile)) {
                $zip->addFile($dbFile, 'database/database.sqlite');
            }
        }

        $manifest = json_encode([
            'app' => config('app.name'),
            'created_at' => now()->toIso8601String(),
            'db_connection' => config('database.default'),
            'php_version' => PHP_VERSION,
        ], JSON_PRETTY_PRINT);

        $zip->addFromString('manifest.json', (string) $manifest);
        $zip->close();

        return $filename;
    }

    /**
     * @return list<array{name: string, size_kb: float, modified: string}>
     */
    public function listBackups(): array
    {
        $disk = Storage::disk('backups');
        $files = $disk->files();
        $out = [];

        foreach ($files as $file) {
            if (! str_ends_with($file, '.zip')) {
                continue;
            }
            $out[] = [
                'name' => basename($file),
                'size_kb' => round($disk->size($file) / 1024, 1),
                'modified' => date('Y-m-d H:i:s', $disk->lastModified($file)),
            ];
        }

        usort($out, fn (array $a, array $b): int => strcmp($b['modified'], $a['modified']));

        return $out;
    }

    public function deleteBackup(string $filename): void
    {
        $safe = basename($filename);
        Storage::disk('backups')->delete($safe);
    }
}
