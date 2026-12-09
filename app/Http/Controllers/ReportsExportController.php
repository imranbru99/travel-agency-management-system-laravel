<?php

namespace App\Http\Controllers;

use App\Modules\Reports\Services\ReportService;
use App\Modules\Settings\Services\SettingsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsExportController extends Controller
{
    public function export(Request $request, string $report, string $format, ReportService $reports, SettingsService $settings): Response|StreamedResponse
    {
        abort_unless(Auth::user()?->can('reports.export') || Auth::user()?->can('reports.view'), 403);

        $from = (string) $request->query('from', now()->startOfMonth()->toDateString());
        $to = (string) $request->query('to', now()->toDateString());

        [$title, $headers, $rows] = match ($report) {
            'service-profit' => [
                'Service-Wise Profit Report',
                ['Service', 'Invoices', 'Revenue (BDT)', 'Cost (BDT)', 'Profit (BDT)'],
                array_map(fn (array $r): array => [ucfirst($r['service']), $r['count'], $r['revenue'], $r['cost'], $r['profit']], $reports->serviceWiseProfit($from, $to)),
            ],
            'customer-aging' => [
                'Customer Due & Aging Report',
                ['Customer', 'Phone', '0-30 Days', '31-60 Days', '61-90 Days', '90+ Days', 'Total Due'],
                array_map(fn (array $r): array => array_values($r), $reports->customerDueAging()),
            ],
            'supplier-payables' => [
                'Supplier Payables Report',
                ['Supplier', 'Type', 'Billed', 'Paid', 'Balance Due'],
                array_map(fn (array $r): array => array_values($r), $reports->supplierPayables()),
            ],
            'trial-balance' => [
                'Trial Balance',
                ['Code', 'Account', 'Type', 'Debit (BDT)', 'Credit (BDT)'],
                array_map(fn (array $r): array => array_values($r), $reports->trialBalance($to)['rows']),
            ],
            'staff-sales' => [
                'Staff-Wise Sales & Profit Report',
                ['Staff Member', 'Invoices', 'Sales (BDT)', 'Profit (BDT)'],
                array_map(fn (array $r): array => array_values($r), $reports->staffPerformance($from, $to)),
            ],
            'umrah-pnl' => [
                'Umrah Group P&L & Occupancy',
                ['Group', 'Code', 'Departure', 'Booked', 'Quota', 'Revenue', 'Collected', 'Due', 'Profit'],
                array_map(fn (array $r): array => array_values($r), $reports->umrahGroupPnl()),
            ],
            default => abort(404),
        };

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headers, $rows): void {
                $out = fopen('php://output', 'w');
                if ($out === false) {
                    return;
                }
                fputcsv($out, $headers);
                foreach ($rows as $row) {
                    fputcsv($out, $row);
                }
                fclose($out);
            }, "{$report}-{$from}-to-{$to}.csv", ['Content-Type' => 'text/csv']);
        }

        return Pdf::loadView('pdf.report', [
            'title' => $title,
            'from' => $from,
            'to' => $to,
            'headers' => $headers,
            'rows' => $rows,
            'settings' => $settings,
        ])->setPaper('a4', 'landscape')->stream("{$report}-{$from}-to-{$to}.pdf");
    }
}
