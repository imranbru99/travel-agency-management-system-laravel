<?php

namespace App\Filament\Widgets;

use App\Modules\Reports\Services\ReportService;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class SalesByServiceChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Sales & Profit by Service (MTD)';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('reports.view') || $user->can('invoices.view_any'));
    }

    protected function getData(): array
    {
        $rows = app(ReportService::class)->serviceWiseProfit(
            now()->startOfYear()->toDateString(),
            now()->toDateString()
        );

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (BDT)',
                    'data' => array_map(fn (array $r): float => (float) $r['revenue'], $rows),
                    'backgroundColor' => '#10b981',
                ],
                [
                    'label' => 'Gross Profit (BDT)',
                    'data' => array_map(fn (array $r): float => (float) $r['profit'], $rows),
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => array_map(fn (array $r): string => ucfirst(str_replace('_', ' ', $r['service'])), $rows),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
