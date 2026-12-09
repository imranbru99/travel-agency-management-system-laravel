<?php

namespace App\Filament\Widgets;

use App\Modules\Customers\Models\Customer;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Leads\Models\FollowUp;
use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Visa\Models\VisaFile;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class OperationsAlertsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        $user = Auth::user();

        return $user !== null && ! $user->hasRole('supplier');
    }

    protected function getStats(): array
    {
        $activeVisas = VisaFile::query()->whereNotIn('status', ['delivered', 'closed', 'rejected'])->count();
        $upcomingUmrah = UmrahGroup::query()->whereDate('departure_date', '>=', now()->toDateString())->count();
        $checkInsSoon = HotelBooking::query()
            ->where('status', '!=', 'cancelled')
            ->whereBetween('check_in', [now()->toDateString(), now()->addDay()->toDateString()])
            ->count();
        $expiringPassports = Customer::query()
            ->whereNotNull('passport_expiry_date')
            ->whereDate('passport_expiry_date', '<=', now()->addMonths(6))
            ->count();
        $overdueFollowUps = FollowUp::query()
            ->where('status', 'pending')
            ->where('due_at', '<', now())
            ->count();

        return [
            Stat::make('Active Visa Files', (string) $activeVisas)
                ->description('In processing pipeline')
                ->color('info'),
            Stat::make('Upcoming Umrah Groups', (string) $upcomingUmrah)
                ->description('Open & scheduled departures')
                ->color('success'),
            Stat::make('Hotel Check-ins (48h)', (string) $checkInsSoon)
                ->description('Today & tomorrow')
                ->color('primary'),
            Stat::make('Alerts (Passports / Follow-ups)', "{$expiringPassports} / {$overdueFollowUps}")
                ->description('Passports <6m / Overdue calls')
                ->color($overdueFollowUps > 0 ? 'danger' : 'warning'),
        ];
    }
}
