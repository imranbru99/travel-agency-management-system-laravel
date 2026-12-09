<?php

namespace App\Http\Controllers;

use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Services\QrCodeService;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPackage;
use App\Modules\Umrah\Models\UmrahPassenger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UmrahPdfController extends Controller
{
    public function manifest(UmrahGroup $group, SettingsService $settings): Response
    {
        abort_unless(Auth::user()?->can('view', $group) ?? false, 403);

        $group->load(['package', 'passengers.customer', 'passengers.makkahRoom', 'passengers.madinahRoom']);

        return Pdf::loadView('pdf.umrah-manifest', [
            'group' => $group,
            'settings' => $settings,
        ])->setPaper('a4', 'landscape')->stream("{$group->group_code}-manifest.pdf");
    }

    public function roomingList(UmrahGroup $group, SettingsService $settings): Response
    {
        abort_unless(Auth::user()?->can('view', $group) ?? false, 403);

        $group->load(['package', 'rooms.makkahPassengers.customer', 'rooms.madinahPassengers.customer']);

        return Pdf::loadView('pdf.umrah-rooming', [
            'group' => $group,
            'settings' => $settings,
        ])->setPaper('a4')->stream("{$group->group_code}-rooming.pdf");
    }

    public function roomingCsv(UmrahGroup $group): StreamedResponse
    {
        abort_unless(Auth::user()?->can('view', $group) ?? false, 403);

        $group->load(['passengers.customer', 'passengers.makkahRoom', 'passengers.madinahRoom']);

        return response()->streamDownload(function () use ($group): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fputcsv($out, ['Code', 'Passenger Name', 'Gender', 'Passport Last 4', 'Sharing', 'Makkah Room', 'Madinah Room', 'Bus Seat', 'Visa Status', 'Phone']);
            foreach ($group->passengers as $p) {
                fputcsv($out, [
                    $p->passenger_code,
                    $p->customer->name,
                    $p->gender,
                    $p->passport_last4,
                    $p->sharing_type,
                    $p->makkahRoom !== null ? $p->makkahRoom->room_number : 'Unassigned',
                    $p->madinahRoom !== null ? $p->madinahRoom->room_number : 'Unassigned',
                    $p->bus_seat_no ?? '',
                    $p->visa_status,
                    $p->customer->phone,
                ]);
            }
            fclose($out);
        }, "{$group->group_code}-rooming.csv", ['Content-Type' => 'text/csv']);
    }

    public function pilgrimIdCard(UmrahPassenger $passenger, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);
        $isOwner = (int) $passenger->customer->user_id === (int) $user->id;
        abort_unless($isOwner || $user->can('view', $passenger), 403);

        $passenger->load(['customer', 'group.package', 'makkahRoom', 'madinahRoom']);

        return Pdf::loadView('pdf.pilgrim-id-card', [
            'passenger' => $passenger,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(url("/track?file={$passenger->passenger_code}"), 110),
        ])->setPaper('a6', 'portrait')->stream("{$passenger->passenger_code}-id-card.pdf");
    }

    public function packageBrochure(UmrahPackage $package, SettingsService $settings): Response
    {
        $package->load(['groups' => fn ($q) => $q->where('status', 'open')->orderBy('departure_date')]);

        return Pdf::loadView('pdf.umrah-brochure', [
            'package' => $package,
            'settings' => $settings,
        ])->setPaper('a4')->stream("{$package->slug}-brochure.pdf");
    }
}
