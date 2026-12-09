<?php

namespace App\Http\Controllers;

use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Packages\Models\TourBooking;
use App\Modules\System\Support\SensitiveHash;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Website\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationTrackingController extends Controller
{
    public function index(Request $request): View
    {
        return view('public.track', [
            'result' => null,
            'prefillFile' => (string) $request->query('file', ''),
            'errorMessage' => null,
        ]);
    }

    public function lookup(Request $request, CaptchaService $captcha): View
    {
        $validated = $request->validate([
            'file_number' => ['required', 'string', 'max:40'],
            'verification_digits' => ['required', 'string', 'min:4', 'max:4'],
        ]);

        if (! $captcha->verify($request)) {
            return view('public.track', [
                'result' => null,
                'prefillFile' => $validated['file_number'],
                'errorMessage' => 'Security verification failed. Please try again.',
            ]);
        }

        $code = strtoupper(trim($validated['file_number']));
        $digits = strtoupper(trim($validated['verification_digits']));
        $result = $this->findMinimalStatus($code, $digits);

        return view('public.track', [
            'result' => $result,
            'prefillFile' => $code,
            'errorMessage' => $result === null ? 'No matching application found for that file number and last 4 digits.' : null,
        ]);
    }

    /**
     * Returns strictly minimal, non-PII milestone data.
     *
     * @return array<string, mixed>|null
     */
    private function findMinimalStatus(string $code, string $digits): ?array
    {
        $visa = VisaFile::query()
            ->where('file_number', $code)
            ->with(['customer', 'country', 'visaType', 'statusLogs'])
            ->first();

        if ($visa !== null && $this->matchesDigits($visa->customer->phone, $visa->customer->passport_last4, $digits)) {
            return [
                'type' => 'Visa Application',
                'reference' => $visa->file_number,
                'title' => "{$visa->country->name} — {$visa->visaType->name}",
                'status' => $visa->status->label(),
                'completion' => $visa->completion_percent,
                'expected_date' => $visa->expected_result_date?->format('d M Y'),
                'timeline' => $visa->statusLogs->map(fn ($l): array => [
                    'date' => $l->logged_at->format('d M Y, h:i A'),
                    'stage' => ucwords(str_replace('_', ' ', $l->to_status)),
                    'note' => $l->note,
                ])->all(),
            ];
        }

        $umrah = UmrahPassenger::query()
            ->where('passenger_code', $code)
            ->with(['customer', 'group.package'])
            ->first();

        if ($umrah !== null && $this->matchesDigits($umrah->customer->phone, $umrah->passport_last4, $digits)) {
            return [
                'type' => 'Umrah Registration',
                'reference' => $umrah->passenger_code,
                'title' => $umrah->group->package->name.' ('.$umrah->group->name.')',
                'status' => ucfirst($umrah->status).' · Visa: '.ucfirst($umrah->visa_status),
                'completion' => $umrah->doc_completion_percent,
                'expected_date' => $umrah->group->departure_date->format('d M Y'),
                'timeline' => [
                    ['date' => $umrah->created_at?->format('d M Y') ?? '', 'stage' => 'Registered', 'note' => "Sharing: {$umrah->sharing_type}"],
                    ['date' => $umrah->group->departure_date->format('d M Y'), 'stage' => 'Scheduled Departure', 'note' => "Visa status: {$umrah->visa_status}, Ticket: {$umrah->ticket_status}"],
                ],
            ];
        }

        $tour = TourBooking::query()->where('booking_code', $code)->with(['customer', 'package'])->first();
        if ($tour !== null && $this->matchesDigits($tour->customer->phone, $tour->customer->passport_last4, $digits)) {
            return [
                'type' => 'Tour Package Booking',
                'reference' => $tour->booking_code,
                'title' => $tour->package->title,
                'status' => ucwords(str_replace('_', ' ', $tour->status)),
                'completion' => $tour->status === 'confirmed' ? 100 : 50,
                'expected_date' => $tour->travel_date->format('d M Y'),
                'timeline' => [
                    ['date' => $tour->travel_date->format('d M Y'), 'stage' => 'Scheduled Travel Date', 'note' => "{$tour->adults_count} Adult(s), {$tour->children_count} Child(ren)"],
                ],
            ];
        }

        $hotel = HotelBooking::query()->where('booking_code', $code)->with(['customer', 'hotel'])->first();
        if ($hotel !== null && $this->matchesDigits($hotel->customer->phone, $hotel->customer->passport_last4, $digits)) {
            return [
                'type' => 'Hotel Reservation',
                'reference' => $hotel->booking_code,
                'title' => $hotel->hotel->name,
                'status' => ucwords(str_replace('_', ' ', $hotel->status)),
                'completion' => $hotel->status === 'voucher_issued' ? 100 : 60,
                'expected_date' => $hotel->check_in?->format('d M Y'),
                'timeline' => [
                    ['date' => $hotel->check_in?->format('d M Y') ?? '', 'stage' => 'Check-In', 'note' => "{$hotel->nights} night(s), {$hotel->meal_plan}"],
                ],
            ];
        }

        return null;
    }

    private function matchesDigits(?string $phone, ?string $passportLast4, string $digits): bool
    {
        $phoneLast4 = SensitiveHash::lastDigits($phone, 4);

        return ($phoneLast4 !== null && $phoneLast4 === $digits)
            || ($passportLast4 !== null && strtoupper($passportLast4) === $digits);
    }
}
