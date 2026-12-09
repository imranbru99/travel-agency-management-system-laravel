<?php

namespace App\Modules\Visa\Services;

use App\Modules\Accounts\Enums\InvoiceStatus;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Accounts\Models\InvoiceItem;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\System\Support\Money;
use App\Modules\Visa\Enums\VisaStatus;
use App\Modules\Visa\Models\VisaDocument;
use App\Modules\Visa\Models\VisaFile;
use App\Modules\Visa\Models\VisaStatusLog;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaService
{
    public function __construct(private readonly AccountingService $accounting) {}

    public function initializeFile(VisaFile $file): VisaFile
    {
        return DB::transaction(function () use ($file): VisaFile {
            if ($file->visaCountry !== null && $file->documents()->count() === 0) {
                $templates = $file->visaCountry->checklistTemplates()->get();
                foreach ($templates as $tpl) {
                    VisaDocument::query()->create([
                        'visa_file_id' => $file->id,
                        'checklist_template_id' => $tpl->id,
                        'title' => $tpl->title,
                        'is_mandatory' => $tpl->is_mandatory,
                        'status' => 'missing',
                    ]);
                }
            }

            if ($file->statusLogs()->count() === 0) {
                VisaStatusLog::query()->create([
                    'visa_file_id' => $file->id,
                    'from_status' => null,
                    'to_status' => $file->status->value,
                    'user_id' => Auth::id(),
                    'note' => 'Visa file opened',
                    'notified_customer' => false,
                    'logged_at' => now(),
                ]);
            }

            $this->recalculateFinancials($file);
            $this->recalculateCompletion($file);

            return $file->refresh();
        });
    }

    public function recalculateFinancials(VisaFile $file): VisaFile
    {
        $directCosts = Money::add(
            Money::add($file->embassy_fee, $file->courier_fee),
            Money::add($file->other_fee, $file->supplier_cost)
        );
        $profit = Money::sub($file->selling_price, $directCosts);
        $file->updateQuietly(['profit_amount' => $profit]);

        return $file->refresh();
    }

    public function recalculateCompletion(VisaFile $file): VisaFile
    {
        $docs = $file->documents()->get();
        $total = $docs->count();
        if ($total === 0) {
            $file->updateQuietly(['completion_percent' => 0]);

            return $file->refresh();
        }

        $completed = $docs->whereIn('status', ['received', 'verified'])->count();
        $percent = (int) round(($completed / $total) * 100);
        $file->updateQuietly(['completion_percent' => $percent]);

        return $file->refresh();
    }

    public function transitionStatus(
        VisaFile $file,
        VisaStatus $newStatus,
        ?string $note = null,
        ?bool $notifyCustomer = null
    ): VisaFile {
        return DB::transaction(function () use ($file, $newStatus, $note, $notifyCustomer): VisaFile {
            $from = $file->status->value;
            $shouldNotify = $notifyCustomer ?? $file->notify_customer_on_change;

            $updates = ['status' => $newStatus];
            if ($newStatus === VisaStatus::SUBMITTED && $file->submission_date === null) {
                $updates['submission_date'] = now()->toDateString();
                if ($file->expected_result_date === null && $file->visaCountry !== null) {
                    $updates['expected_result_date'] = now()->addDays($file->visaCountry->sla_days)->toDateString();
                }
            }

            $file->update($updates);

            VisaStatusLog::query()->create([
                'visa_file_id' => $file->id,
                'from_status' => $from,
                'to_status' => $newStatus->value,
                'user_id' => Auth::id(),
                'note' => $note,
                'notified_customer' => $shouldNotify,
                'logged_at' => now(),
            ]);

            if ($shouldNotify && $file->customer !== null && $file->customer->user !== null) {
                Notification::make()
                    ->title("Visa File {$file->file_number}: {$newStatus->label()}")
                    ->body($note ?: "Your visa application status is now {$newStatus->label()}.")
                    ->info()
                    ->sendToDatabase($file->customer->user);
            }

            return $file->refresh();
        });
    }

    public function generateInvoice(VisaFile $file): Invoice
    {
        return DB::transaction(function () use ($file): Invoice {
            if ($file->invoice !== null) {
                return $file->invoice;
            }

            $cost = Money::add(
                Money::add($file->embassy_fee, $file->courier_fee),
                Money::add($file->other_fee, $file->supplier_cost)
            );

            $invoice = Invoice::query()->create([
                'branch_id' => $file->branch_id,
                'customer_id' => $file->customer_id,
                'service_type' => 'visa',
                'billable_type' => $file->getMorphClass(),
                'billable_id' => $file->id,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->addDays(5)->toDateString(),
                'currency' => $file->currency,
                'exchange_rate' => $file->exchange_rate,
                'status' => InvoiceStatus::SENT,
                'assigned_to' => $file->officer_id ?? Auth::id(),
            ]);

            $countryName = $file->country !== null ? $file->country->name : 'Destination';
            $typeName = $file->visaType !== null ? $file->visaType->name : 'Visa';

            InvoiceItem::query()->create([
                'invoice_id' => $invoice->id,
                'service_type' => 'visa',
                'description' => "{$countryName} {$typeName} Processing ({$file->file_number})",
                'quantity' => 1,
                'unit_price' => $file->selling_price,
                'cost_price' => $cost,
                'supplier_id' => $file->supplier_id,
                'sort_order' => 1,
            ]);

            $invoice = $this->accounting->recalculateInvoice($invoice);
            $file->updateQuietly(['invoice_id' => $invoice->id]);

            if ($file->supplier_id !== null && Money::compare($file->supplier_cost, '0') > 0) {
                $this->accounting->recordSupplierBill([
                    'branch_id' => $file->branch_id,
                    'supplier_id' => $file->supplier_id,
                    'service_type' => 'visa',
                    'billable_type' => $file->getMorphClass(),
                    'billable_id' => $file->id,
                    'reference_no' => $file->file_number,
                    'bill_date' => now()->toDateString(),
                    'due_date' => now()->addDays(10)->toDateString(),
                    'currency' => $file->currency,
                    'exchange_rate' => $file->exchange_rate,
                    'amount' => $file->supplier_cost,
                ]);
            }

            return $invoice;
        });
    }
}
