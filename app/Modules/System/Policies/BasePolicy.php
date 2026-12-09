<?php

namespace App\Modules\System\Policies;

use App\Models\User;
use App\Modules\System\Enums\RoleName;
use Illuminate\Database\Eloquent\Model;

abstract class BasePolicy
{
    abstract protected function module(): string;

    /**
     * Columns checked for row-level ownership when a user has `.view` but not `.view_any`.
     *
     * @return list<string>
     */
    protected function ownerColumns(): array
    {
        return ['assigned_to', 'created_by', 'staff_id', 'officer_id'];
    }

    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole(RoleName::SUPER_ADMIN->value)) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        $module = $this->module();

        return $user->can("{$module}.view_any") || $user->can("{$module}.view");
    }

    public function view(User $user, Model $record): bool
    {
        $module = $this->module();
        if ($user->can("{$module}.view_any")) {
            return true;
        }

        if (! $user->can("{$module}.view")) {
            return false;
        }

        return $this->isOwner($user, $record);
    }

    public function create(User $user): bool
    {
        return $user->can("{$this->module()}.create");
    }

    public function update(User $user, Model $record): bool
    {
        $module = $this->module();
        if (! $user->can("{$module}.edit")) {
            return false;
        }

        if ($user->can("{$module}.view_any")) {
            return true;
        }

        return $this->isOwner($user, $record);
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->can("{$this->module()}.delete");
    }

    public function approve(User $user, ?Model $record = null): bool
    {
        return $user->can("{$this->module()}.approve");
    }

    public function export(User $user): bool
    {
        return $user->can("{$this->module()}.export");
    }

    protected function isOwner(User $user, Model $record): bool
    {
        $hasAnyOwnerColumn = false;
        foreach ($this->ownerColumns() as $column) {
            if (array_key_exists($column, $record->getAttributes())) {
                $hasAnyOwnerColumn = true;
                if ((int) $record->getAttribute($column) === (int) $user->id) {
                    return true;
                }
            }
        }

        return ! $hasAnyOwnerColumn;
    }
}
