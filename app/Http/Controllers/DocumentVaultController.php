<?php

namespace App\Http\Controllers;

use App\Modules\Customers\Models\CustomerDocument;
use App\Modules\System\Models\DocumentAccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentVaultController extends Controller
{
    public function download(Request $request, CustomerDocument $document): StreamedResponse
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwnerCustomer = $document->customer !== null && (int) $document->customer->user_id === (int) $user->id;
        abort_unless($isOwnerCustomer || $user->can('customers.view') || $user->can('customers.view_any'), 403);

        abort_unless(Storage::disk($document->disk)->exists($document->file_path), 404);

        DocumentAccessLog::query()->create([
            'user_id' => $user->id,
            'document_type' => CustomerDocument::class,
            'document_id' => $document->id,
            'disk' => $document->disk,
            'path' => $document->file_path,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'accessed_at' => now(),
        ]);

        return Storage::disk($document->disk)->download(
            $document->file_path,
            $document->original_filename ?: basename($document->file_path)
        );
    }
}
