<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use App\Modules\System\Services\PermissionRegistry;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Role;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    /** @var list<string> */
    private array $selectedPermissions = [];

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Role $record */
        $record = $this->record;
        $assigned = $record->permissions()->pluck('name')->all();

        $matrix = [];
        foreach (PermissionRegistry::modules() as $module => $actions) {
            $matrix[$module] = array_values(array_filter(
                $assigned,
                fn (string $perm): bool => str_starts_with($perm, "{$module}.")
            ));
        }

        $data['matrix'] = $matrix;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $matrix = Arr::pull($data, 'matrix', []);
        $this->selectedPermissions = is_array($matrix) ? array_values(Arr::flatten($matrix)) : [];

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var Role $record */
        $record = $this->record;
        $record->syncPermissions($this->selectedPermissions);
    }
}
