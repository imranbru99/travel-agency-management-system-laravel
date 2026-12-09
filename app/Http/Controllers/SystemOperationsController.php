<?php

namespace App\Http\Controllers;

use App\Modules\System\Services\ImportCenterService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SystemOperationsController extends Controller
{
    public function downloadImportTemplate(string $type): StreamedResponse
    {
        abort_unless(Auth::user()?->can('imports.view') ?? false, 403);

        $templates = ImportCenterService::templates();
        abort_unless(isset($templates[$type]), 404);

        $headers = $templates[$type];

        return response()->streamDownload(function () use ($headers): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fputcsv($out, $headers);
            fclose($out);
        }, "template-{$type}.csv", ['Content-Type' => 'text/csv']);
    }

    public function downloadBackup(string $filename): StreamedResponse
    {
        abort_unless(Auth::user()?->can('backups.view') ?? false, 403);

        $safe = basename($filename);
        abort_unless(str_ends_with($safe, '.zip') && Storage::disk('backups')->exists($safe), 404);

        return Storage::disk('backups')->download($safe);
    }
}
