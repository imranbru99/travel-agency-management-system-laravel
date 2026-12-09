<?php

namespace App\Filament\Widgets;

use App\Modules\Reports\Services\ReportService;
use App\Modules\Suppliers\Models\SupplierBill;
use App\Modules\System\Support\Money;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ExecutiveKpiStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('reports.view') || $user->can('invoices.view'));
    }

    protected function getStats(): array
    {
        $reports = app(ReportService::class);
        $mtd = $reports->periodSummary(now()->startOfMonth()->toDateString(), now()->toDateString());
        $supplierPayables = Money::normalize((string) SupplierBill::query()->where('status', '!=', 'void')->sum('due_amount'));

        return [
            Stat::make('Month-to-Date Sales', Money::format($mtd['sales']))
                ->description("{$mtd['invoice_count']} invoices this month")
                ->color('primary')
                ->icon('heroicon-o-banknotes'),
            Stat::make('Month-to-Date Collection', Money::format($mtd['collection']))
                ->description('Posted customer receipts')
                ->color('success')
                ->icon('heroicon-o-arrow-trending-up'),
            Stat::make('Customer Dues', Money::format($mtd['dues']))
                ->description('Receivables pending collection')
                ->color('warning')
                ->icon('heroicon-o-clock'),
            Stat::make('Supplier Payables', Money::format($supplierPayables))
                ->description('Open vendor bills')
                ->color('danger')
                ->icon('heroicon-o-truck'),
        ];
    }
}
