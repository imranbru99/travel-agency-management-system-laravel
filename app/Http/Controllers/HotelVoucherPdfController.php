<?php

namespace App\Http\Controllers;

use App\Modules\Hotels\Models\HotelVoucher;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class HotelVoucherPdfController extends Controller
{
    public function pdf(HotelVoucher $voucher, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwner = (int) $voucher->booking->customer->user_id === (int) $user->id;
        abort_unless($isOwner || $user->can('view', $voucher->booking), 403);

        $voucher->load(['booking.hotel.country', 'booking.customer', 'booking.supplier', 'issuer']);

        return Pdf::loadView('pdf.hotel-voucher', [
            'voucher' => $voucher,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(route('hotels.voucher.public', $voucher->share_token), 100),
        ])->setPaper('a4')->stream("{$voucher->voucher_number}.pdf");
    }

    public function publicVoucher(string $token, SettingsService $settings, QrCodeService $qr): Response
    {
        $voucher = HotelVoucher::query()
            ->where('share_token', $token)
            ->with(['booking.hotel.country', 'booking.customer', 'booking.supplier'])
            ->firstOrFail();

        return Pdf::loadView('pdf.hotel-voucher', [
            'voucher' => $voucher,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(route('hotels.voucher.public', $voucher->share_token), 100),
        ])->setPaper('a4')->stream("{$voucher->voucher_number}.pdf");
    }
}
