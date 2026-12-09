<?php

namespace App\Http\Controllers;

use App\Modules\Packages\Models\TourBooking;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class TourPdfController extends Controller
{
    public function voucher(TourBooking $booking, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwner = (int) $booking->customer->user_id === (int) $user->id;
        abort_unless($isOwner || $user->can('view', $booking), 403);

        $booking->load(['customer', 'package.itineraryDays', 'departure']);

        return Pdf::loadView('pdf.tour-voucher', [
            'booking' => $booking,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(url("/track?file={$booking->booking_code}"), 95),
        ])->setPaper('a4')->stream("{$booking->booking_code}-itinerary.pdf");
    }
}
