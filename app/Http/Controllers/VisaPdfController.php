<?php

namespace App\Http\Controllers;

use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Services\QrCodeService;
use App\Modules\Visa\Models\VisaFile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class VisaPdfController extends Controller
{
    public function document(VisaFile $visaFile, string $type, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwnerCustomer = $visaFile->customer !== null && (int) $visaFile->customer->user_id === (int) $user->id;
        abort_unless($isOwnerCustomer || $user->can('view', $visaFile), 403);

        if (! in_array($type, ['cover-sheet', 'doc-receipt', 'status-slip'], true)) {
            abort(404);
        }

        $visaFile->load(['customer', 'country', 'visaType', 'applicants', 'documents', 'statusLogs.user', 'officer']);

        $title = match ($type) {
            'cover-sheet' => 'VISA APPLICATION COVER SHEET',
            'doc-receipt' => 'DOCUMENT RECEIPT ACKNOWLEDGEMENT',
            default => 'VISA FILE STATUS SLIP',
        };

        return Pdf::loadView('pdf.visa-slip', [
            'visaFile' => $visaFile,
            'type' => $type,
            'title' => $title,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(url("/track?file={$visaFile->file_number}"), 100),
        ])->setPaper('a4')->stream("{$visaFile->file_number}-{$type}.pdf");
    }
}
