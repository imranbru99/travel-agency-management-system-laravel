<?php

namespace App\Filament\Pages;

use App\Modules\Reports\Services\ReportService;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class FinancialReportsCenter extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationGroup = 'Reports & Analytics';

    protected static ?string $navigationLabel = 'Financial & Operations Reports';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.financial-reports-center';

    public string $fromDate = '';

    public string $toDate = '';

    public string $activeTab = 'summary';

    public static function canAccess(): bool
    {
        return Auth::user()?->can('reports.view') ?? false;
    }

    public function mount(): void
    {
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->toDateString();
    }

    /**
     * @return array<string, mixed>
     */
    public function getReportDataProperty(): array
    {
        $service = app(ReportService::class);

        return [
            'summary' => $service->periodSummary($this->fromDate, $this->toDate),
            'services' => $service->serviceWiseProfit($this->fromDate, $this->toDate),
            'staff' => $service->staffPerformance($this->fromDate, $this->toDate),
            'aging' => $service->customerDueAging(),
            'suppliers' => $service->supplierPayables(),
            'trial' => $service->trialBalance($this->toDate),
            'income' => $service->incomeStatement($this->fromDate, $this->toDate),
            'balance' => $service->balanceSheet($this->toDate),
            'visa' => $service->visaAnalytics(),
            'umrah' => $service->umrahGroupPnl(),
            'refunds' => $service->refundSummary($this->fromDate, $this->toDate),
        ];
    }
}
