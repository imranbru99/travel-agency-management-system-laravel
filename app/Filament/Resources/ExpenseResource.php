<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Modules\Accounts\Enums\PaymentMethod;
use App\Modules\Accounts\Models\Expense;
use App\Modules\Accounts\Services\AccountingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-down';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('expense_category_id')->relationship('category', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('bank_account_id')->relationship('bankAccount', 'name')->searchable()->preload()->required(),
            Forms\Components\DatePicker::make('expense_date')->default(now())->required(),
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('৳')->required(),
            Forms\Components\Select::make('payment_method')->options(PaymentMethod::options())->default('cash')->required(),
            Forms\Components\TextInput::make('reference_no'),
            Forms\Components\Toggle::make('is_recurring')->label('Recurring Monthly Expense'),
            Forms\Components\FileUpload::make('attachment_path')->disk('private_vault')->directory('expense-vouchers'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('voucher_number')->badge()->searchable(),
                Tables\Columns\TextColumn::make('expense_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money(fn (Expense $r): string => $r->currency)->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'rejected' => 'danger',
                    default => 'warning',
                }),
            ])
            ->defaultSort('expense_date', 'desc')
            ->actions([
                Tables\Actions\Action::make('approve_pay')
                    ->label('Approve & Post')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Expense $record): bool => $record->status === 'pending' && (Auth::user()?->can('expenses.approve') ?? false))
                    ->requiresConfirmation()
                    ->action(function (Expense $record, AccountingService $accounting): void {
                        $accounting->postApprovedExpense($record);
                        Notification::make()->title("Expense {$record->voucher_number} approved & posted to ledger")->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageExpenses::route('/'),
        ];
    }
}
