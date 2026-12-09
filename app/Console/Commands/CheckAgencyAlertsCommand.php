<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Accounts\Models\Invoice;
use App\Modules\Customers\Models\Customer;
use App\Modules\Leads\Models\FollowUp;
use App\Modules\System\Enums\RoleName;
use App\Modules\Visa\Models\VisaFile;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class CheckAgencyAlertsCommand extends Command
{
    protected $signature = 'tams:check-alerts';

    protected $description = 'Dispatch in-app reminders for expiring passports/visas, overdue customer dues, and pending follow-ups.';

    public function handle(): int
    {
        $expiringPassports = Customer::query()
            ->whereNotNull('passport_expiry_date')
            ->whereDate('passport_expiry_date', '<=', now()->addMonths(6))
            ->count();

        $expiringVisas = VisaFile::query()
            ->whereNotNull('visa_expiry_date')
            ->whereBetween('visa_expiry_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->count();

        $overdueDues = Invoice::query()
            ->where('due_amount', '>', 0)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        $overdueFollowUps = FollowUp::query()
            ->where('status', 'pending')
            ->where('due_at', '<', now())
            ->count();

        $managers = User::query()
            ->where('is_active', true)
            ->role([RoleName::SUPER_ADMIN->value, RoleName::MANAGER->value])
            ->get();

        foreach ($managers as $user) {
            Notification::make()
                ->title('Daily Operations & Expiry Alerts')
                ->body("Expiring Passports (<6m): {$expiringPassports} | Visas Expiring (<30d): {$expiringVisas} | Overdue Dues: {$overdueDues} | Overdue Follow-ups: {$overdueFollowUps}")
                ->warning()
                ->sendToDatabase($user);
        }

        $this->info("Alerts dispatched to {$managers->count()} managers.");

        return self::SUCCESS;
    }
}
