<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Reports\Services\ReportService;
use App\Modules\System\Enums\RoleName;
use App\Modules\System\Support\Money;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class SendDailyOwnerSummaryCommand extends Command
{
    protected $signature = 'tams:daily-owner-summary';

    protected $description = 'Send daily financial digest to Owner/Director and Super Admin.';

    public function handle(ReportService $reports): int
    {
        $today = now()->toDateString();
        $summary = $reports->periodSummary($today, $today);

        $owners = User::query()
            ->where('is_active', true)
            ->role([RoleName::SUPER_ADMIN->value, RoleName::OWNER->value])
            ->get();

        $body = sprintf(
            'Today (%s) — Sales: %s | Collected: %s | Dues: %s | Expenses: %s | Net Profit: %s',
            $today,
            Money::format($summary['sales']),
            Money::format($summary['collection']),
            Money::format($summary['dues']),
            Money::format($summary['expenses']),
            Money::format($summary['profit'])
        );

        foreach ($owners as $owner) {
            Notification::make()
                ->title('Daily Owner Financial Summary')
                ->body($body)
                ->success()
                ->sendToDatabase($owner);
        }

        $this->info($body);

        return self::SUCCESS;
    }
}
