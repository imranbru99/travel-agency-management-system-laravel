<?php

namespace App\Http\Controllers;

use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\Receipt;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountingPdfController extends Controller
{
    public function invoicePdf(Invoice $invoice, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwnerCustomer = $invoice->customer !== null && (int) $invoice->customer->user_id === (int) $user->id;
        abort_unless($isOwnerCustomer || $user->can('view', $invoice), 403);

        $invoice->load(['customer', 'items', 'allocations.receipt']);

        return Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'settings' => $settings,
            'qrUri' => $qr->dataUri(route('invoices.public', $invoice->share_token), 110),
        ])->setPaper('a4')->stream("{$invoice->invoice_number}.pdf");
    }

    public function receiptPdf(Receipt $receipt, SettingsService $settings, QrCodeService $qr): Response
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        $isOwnerCustomer = $receipt->customer !== null && (int) $receipt->customer->user_id === (int) $user->id;
        abort_unless($isOwnerCustomer || $user->can('view', $receipt), 403);

        $receipt->load(['customer', 'allocations.invoice', 'bankAccount', 'receiver']);

        return Pdf::loadView('pdf.receipt', [
            'receipt' => $receipt,
            'settings' => $settings,
            'qrUri' => $qr->dataUri("{$receipt->receipt_number}|{$receipt->amount}|{$receipt->currency}", 100),
        ])->setPaper('a4')->stream("{$receipt->receipt_number}.pdf");
    }

    public function publicInvoice(string $token, SettingsService $settings): View
    {
        $invoice = Invoice::query()
            ->where('share_token', $token)
            ->with(['customer', 'items', 'allocations.receipt'])
            ->firstOrFail();

        return view('public.invoice-share', [
            'invoice' => $invoice,
            'settings' => $settings,
        ]);
    }
}
