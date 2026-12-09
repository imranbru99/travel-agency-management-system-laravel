<?php

namespace App\Filament\Pages;

use App\Modules\Suppliers\Models\Supplier;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class SupplierStatementPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Accounts & Finance';

    protected static ?string $navigationLabel = 'My Supplier Statement';

    protected static ?int $navigationSort = 20;

    protected static string $view = 'filament.pages.supplier-statement-page';

    public static function canAccess(): bool
    {
        return Auth::user()?->can('supplier_statement.view') ?? false;
    }

    public function getSupplierProperty(): ?Supplier
    {
        $user = Auth::user();
        if ($user === null) {
            return null;
        }

        return Supplier::query()
            ->where('user_id', $user->id)
            ->with(['bills', 'payments'])
            ->first();
    }
}
