<?php

namespace App\Modules\Website\Services;

use App\Modules\Accounts\Models\Invoice;
use App\Modules\Settings\Services\SettingsService;
use App\Modules\Website\Models\PaymentSubmission;

class PaymentGatewayService
{
    public function __construct(private readonly SettingsService $settings) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function submitManualProof(array $data): PaymentSubmission
    {
        return PaymentSubmission::query()->create([
            'customer_id' => $data['customer_id'],
            'invoice_id' => $data['invoice_id'] ?? null,
            'gateway' => $data['gateway'] ?? 'manual_bkash',
            'amount' => $data['amount'],
            'reference_no' => $data['reference_no'],
            'proof_path' => $data['proof_path'] ?? null,
            'status' => 'pending_verification',
            'notes' => $data['notes'] ?? null,
        ]);
    }

    /**
     * Builds SSLCommerz session payload when configured; returns null if disabled.
     *
     * @return array<string, mixed>|null
     */
    public function prepareSslCommerzPayload(Invoice $invoice): ?array
    {
        if (! (bool) $this->settings->get('sslcommerz_enabled', false)) {
            return null;
        }

        return [
            'store_id' => (string) $this->settings->get('sslcommerz_store_id', config('services.sslcommerz.store_id', '')),
            'total_amount' => (string) $invoice->due_amount,
            'currency' => $invoice->currency,
            'tran_id' => $invoice->invoice_number.'-'.time(),
            'cus_name' => $invoice->customer->name,
            'cus_email' => $invoice->customer->email ?: 'noreply@safaralbarakah.com',
            'cus_phone' => $invoice->customer->phone,
            'product_name' => "Travel Service ({$invoice->invoice_number})",
        ];
    }
}
