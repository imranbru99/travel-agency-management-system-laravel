<?php

namespace App\Filament\Pages;

use App\Modules\Leads\Enums\LeadStatus;
use App\Modules\Leads\Models\Lead;
use App\Modules\Leads\Services\LeadService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class LeadKanbanBoard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationGroup = 'CRM & Sales';

    protected static ?string $navigationLabel = 'Lead Pipeline (Kanban)';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.lead-kanban-board';

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('leads.view') || $user->can('leads.view_any'));
    }

    /**
     * @return array<string, Collection<int, Lead>>
     */
    public function getColumnsProperty(): array
    {
        $user = Auth::user();
        $query = Lead::query()->with('assignedStaff')->latest();

        if ($user !== null && ! $user->can('leads.view_any')) {
            $query->where(function ($q) use ($user): void {
                $q->where('assigned_to', $user->id)->orWhere('created_by', $user->id);
            });
        }

        $leads = $query->get();
        $columns = [];
        foreach (LeadStatus::cases() as $status) {
            $columns[$status->value] = $leads->filter(fn (Lead $lead): bool => $lead->status === $status)->values();
        }

        return $columns;
    }

    public function moveLead(int $leadId, string $newStatus): void
    {
        $lead = Lead::query()->findOrFail($leadId);
        abort_unless(Auth::user()?->can('update', $lead) ?? false, 403);

        $status = LeadStatus::tryFrom($newStatus);
        if ($status === null) {
            return;
        }

        $lead->update(['status' => $status]);
        Notification::make()->title("Moved {$lead->name} to {$status->label()}")->success()->send();
    }

    public function convertLead(int $leadId, LeadService $service): void
    {
        $lead = Lead::query()->findOrFail($leadId);
        abort_unless(Auth::user()?->can('update', $lead) ?? false, 403);

        $customer = $service->convertToCustomer($lead);
        Notification::make()->title("Converted {$lead->name} ({$customer->customer_code})")->success()->send();
    }
}
