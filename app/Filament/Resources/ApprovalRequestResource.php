<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApprovalRequestResource\Pages;
use App\Modules\Accounts\Models\CreditNote;
use App\Modules\Accounts\Services\AccountingService;
use App\Modules\System\Enums\ApprovalStatus;
use App\Modules\System\Models\ApprovalRequest;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ApprovalRequestResource extends Resource
{
    protected static ?string $model = ApprovalRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Approvals Queue';

    protected static ?int $navigationSort = 10;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('action_type')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('amount')->money(fn (ApprovalRequest $r): string => $r->currency),
                Tables\Columns\TextColumn::make('reason')->limit(50),
                Tables\Columns\TextColumn::make('requester.name')->label('Requested By'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (ApprovalStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('reviewer.name')->label('Reviewed By')->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')->since(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (ApprovalRequest $r): bool => $r->status === ApprovalStatus::PENDING && (Auth::user()?->can('approvals.approve') ?? false))
                    ->form([Forms\Components\Textarea::make('review_note')->label('Approval Note')])
                    ->action(function (ApprovalRequest $record, array $data, AccountingService $accounting): void {
                        $record->update([
                            'status' => ApprovalStatus::APPROVED,
                            'reviewed_by' => Auth::id(),
                            'review_note' => $data['review_note'] ?? null,
                            'reviewed_at' => now(),
                        ]);
                        if ($record->approvable instanceof CreditNote) {
                            $accounting->applyApprovedCreditNote($record->approvable);
                        }
                        Notification::make()->title('Approval granted & applied')->success()->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (ApprovalRequest $r): bool => $r->status === ApprovalStatus::PENDING && (Auth::user()?->can('approvals.approve') ?? false))
                    ->form([Forms\Components\Textarea::make('review_note')->label('Rejection Reason')->required()])
                    ->action(function (ApprovalRequest $record, array $data): void {
                        $record->update([
                            'status' => ApprovalStatus::REJECTED,
                            'reviewed_by' => Auth::id(),
                            'review_note' => $data['review_note'],
                            'reviewed_at' => now(),
                        ]);
                        if ($record->approvable instanceof CreditNote) {
                            $record->approvable->update(['status' => 'rejected']);
                        }
                        Notification::make()->title('Request rejected')->warning()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageApprovalRequests::route('/'),
        ];
    }
}
