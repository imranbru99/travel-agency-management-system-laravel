<?php

namespace App\Filament\Widgets;

use App\Modules\Reports\Services\ReportService;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class MonthlyProfitChartWidget extends ChartWidget
{
    protected static ?string $heading = '6-Month Revenue vs Net Profit';

    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('reports.view') || $user->can('accounts.view'));
    }

    protected function getData(): array
    {
        $reports = app(ReportService::class);
        $labels = [];
        $revenues = [];
        $profits = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $summary = $reports->periodSummary(
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString()
            );
            $labels[] = $month->format('M Y');
            $revenues[] = (float) $summary['sales'];
            $profits[] = (float) $summary['profit'];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sales (BDT)',
                    'data' => $revenues,
                    'borderColor' => '#059669',
                    'backgroundColor' => 'rgba(5,150,105,0.15)',
                ],
                [
                    'label' => 'Net Profit (BDT)',
                    'data' => $profits,
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217,119,6,0.15)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
