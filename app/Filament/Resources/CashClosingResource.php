<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CashClosingResource\Pages;
use App\Modules\Accounts\Models\BankAccount;
use App\Modules\Accounts\Models\CashClosing;
use App\Modules\Accounts\Services\AccountingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CashClosingResource extends Resource
{
    protected static ?string $model = CashClosing::class;

    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'Daily Cash Closing';

    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('bank_account_id')
                ->options(fn (): array => BankAccount::query()->where('is_active', true)->pluck('name', 'id')->all())
                ->required(),
            Forms\Components\DatePicker::make('closing_date')->default(now())->required(),
            Forms\Components\TextInput::make('actual_closing')->numeric()->prefix('৳')->required(),
            Forms\Components\Textarea::make('mismatch_note')->columnSpanFull(),
            Forms\Components\Toggle::make('is_locked')->label('Lock Period')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('closing_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('bankAccount.name')->label('Account'),
                Tables\Columns\TextColumn::make('opening_balance')->money('BDT'),
                Tables\Columns\TextColumn::make('total_in')->money('BDT')->color('success'),
                Tables\Columns\TextColumn::make('total_out')->money('BDT')->color('danger'),
                Tables\Columns\TextColumn::make('expected_closing')->money('BDT'),
                Tables\Columns\TextColumn::make('actual_closing')->money('BDT')->weight('bold'),
                Tables\Columns\TextColumn::make('mismatch_amount')->money('BDT')->color(fn (CashClosing $r): string => (float) $r->mismatch_amount !== 0.0 ? 'danger' : 'success'),
                Tables\Columns\IconColumn::make('is_locked')->boolean(),
            ])
            ->defaultSort('closing_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCashClosings::route('/'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function createClosing(array $data): CashClosing
    {
        $bank = BankAccount::query()->findOrFail($data['bank_account_id']);

        return app(AccountingService::class)->recordDailyClosing(
            $bank,
            (string) $data['closing_date'],
            (string) $data['actual_closing'],
            $data['mismatch_note'] ?? null,
            (bool) ($data['is_locked'] ?? true),
        );
    }
}
