<?php

namespace App\Filament\Resources\UmrahPassengerResource\RelationManagers;

use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\System\Support\Money;
use App\Modules\Umrah\Models\UmrahInstallment;
use App\Modules\Umrah\Services\UmrahService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class InstallmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'installments';

    protected static ?string $title = 'Installment Schedule & Payments';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('installment_no')->numeric()->default(1)->required(),
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\DatePicker::make('due_date')->required(),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('৳')->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('installment_no')->label('#'),
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('due_date')->date(),
                Tables\Columns\TextColumn::make('amount')->money('BDT'),
                Tables\Columns\TextColumn::make('paid_amount')->money('BDT')->color('success'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $s): string => match ($s) {
                    'paid' => 'success',
                    'partial' => 'warning',
                    'overdue' => 'danger',
                    default => 'gray',
                }),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('collect')
                    ->label('Collect')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (UmrahInstallment $r): bool => $r->status !== 'paid')
                    ->form([
                        Forms\Components\TextInput::make('amount')->numeric()->required()->default(fn (UmrahInstallment $r): string => Money::sub($r->amount, $r->paid_amount)),
                        Forms\Components\Select::make('payment_method')->options(PaymentMethod::options())->default('bank')->required(),
                        Forms\Components\Select::make('bank_account_id')
                            ->label('Account')
                            ->options(fn (): array => BankAccount::query()->where('is_active', true)->pluck('name', 'id')->all())
                            ->required(),
                        Forms\Components\TextInput::make('reference_no'),
                    ])
                    ->action(function (UmrahInstallment $record, array $data, UmrahService $service): void {
                        $receipt = $service->collectInstallment(
                            $record,
                            (string) $data['amount'],
                            (int) $data['bank_account_id'],
                            (string) $data['payment_method'],
                            $data['reference_no'] ?? null
                        );
                        Notification::make()->title("Collected via Receipt {$receipt->receipt_number}")->success()->send();
                    }),
            ]);
    }
}
