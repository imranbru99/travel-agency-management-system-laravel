<?php

namespace App\Http\Controllers;

use App\Modules\Leads\Models\Quotation;
use App\Modules\Settings\Services\SettingsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuotationPdfController extends Controller
{
    public function pdf(Quotation $quotation, SettingsService $settings): Response
    {
        $user = Auth::user();
        abort_if($user === null || ! $user->can('view', $quotation), 403);

        $quotation->load(['customer', 'lead', 'items', 'assignedStaff']);

        return Pdf::loadView('pdf.quotation', [
            'quotation' => $quotation,
            'settings' => $settings,
        ])->setPaper('a4')->stream("{$quotation->quote_number}.pdf");
    }

    public function publicView(string $token, SettingsService $settings): View
    {
        $quotation = Quotation::query()
            ->where('share_token', $token)
            ->with(['customer', 'lead', 'items', 'assignedStaff'])
            ->firstOrFail();

        return view('public.quotation-share', [
            'quotation' => $quotation,
            'settings' => $settings,
        ]);
    }
}
