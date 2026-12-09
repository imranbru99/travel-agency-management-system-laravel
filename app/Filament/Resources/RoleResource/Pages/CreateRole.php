<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Role;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    /** @var list<string> */
    private array $selectedPermissions = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $matrix = Arr::pull($data, 'matrix', []);
        $this->selectedPermissions = is_array($matrix) ? array_values(Arr::flatten($matrix)) : [];

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var Role $record */
        $record = $this->record;
        $record->syncPermissions($this->selectedPermissions);
    }
}
