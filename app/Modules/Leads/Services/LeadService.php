<?php

namespace App\Modules\Leads\Services;

use App\Models\User;
use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Services\CustomerService;
use App\Modules\Leads\Enums\LeadSource;
use App\Modules\Leads\Enums\LeadStatus;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Models\LeadActivity;
use App\Modules\System\Enums\RoleName;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeadService
{
    public function __construct(private readonly CustomerService $customers) {}

    /**
     * Create a lead (from public website form or CRM) and notify assigned staff.
     *
     * @param  array<string, mixed>  $data
     */
    public function createLead(array $data): Lead
    {
        return DB::transaction(function () use ($data): Lead {
            if (empty($data['assigned_to'])) {
                $data['assigned_to'] = $this->resolveAssignee((string) ($data['interested_service'] ?? 'visa'));
            }

            $data['source'] ??= LeadSource::WEBSITE->value;
            $data['status'] ??= LeadStatus::NEW->value;

            $lead = Lead::query()->create($data);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id(),
                'channel' => 'note',
                'summary' => 'Lead created from '.$lead->source->label(),
                'details' => $lead->notes,
                'activity_at' => now(),
            ]);

            if ($lead->assignedStaff !== null) {
                Notification::make()
                    ->title("New Lead: {$lead->name}")
                    ->body("Service: {$lead->interested_service} | Phone: {$lead->phone}")
                    ->info()
                    ->sendToDatabase($lead->assignedStaff);
            }

            return $lead;
        });
    }

    public function convertToCustomer(Lead $lead): Customer
    {
        return DB::transaction(function () use ($lead): Customer {
            if ($lead->convertedCustomer !== null) {
                return $lead->convertedCustomer;
            }

            $existing = $this->customers->findDuplicates($lead->phone)->first();

            $customer = $existing ?? Customer::query()->create([
                'branch_id' => $lead->branch_id,
                'type' => 'individual',
                'name' => $lead->name,
                'phone' => $lead->phone,
                'whatsapp' => $lead->whatsapp ?? $lead->phone,
                'email' => $lead->email,
                'source' => $lead->source->value,
                'notes' => $lead->notes,
                'assigned_to' => $lead->assigned_to ?? Auth::id(),
            ]);

            $lead->update([
                'status' => LeadStatus::WON,
                'converted_customer_id' => $customer->id,
            ]);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id(),
                'channel' => 'note',
                'summary' => "Converted to Customer ({$customer->customer_code})",
                'activity_at' => now(),
            ]);

            return $customer;
        });
    }

    private function resolveAssignee(string $service): ?int
    {
        $role = match ($service) {
            'umrah' => RoleName::UMRAH_OFFICER->value,
            'visa' => RoleName::VISA_OFFICER->value,
            'hotel', 'tour_package' => RoleName::HOTEL_PACKAGE_EXECUTIVE->value,
            default => RoleName::SALES_EXECUTIVE->value,
        };

        $staffId = User::query()
            ->where('is_active', true)
            ->role($role)
            ->value('id');

        if ($staffId !== null) {
            return (int) $staffId;
        }

        $fallback = User::query()->where('is_active', true)->role(RoleName::MANAGER->value)->value('id');

        return $fallback !== null ? (int) $fallback : null;
    }
}
