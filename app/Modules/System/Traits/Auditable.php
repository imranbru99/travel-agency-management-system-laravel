<?php

namespace App\Modules\System\Traits;

use App\Modules\Settings\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

trait Auditable
{
    use LogsActivity;

    public static function bootAuditable(): void
    {
        static::creating(function (Model $model): void {
            $userId = Auth::id();
            $table = $model->getTable();

            if ($userId !== null) {
                if (Schema::hasColumn($table, 'created_by') && empty($model->getAttribute('created_by'))) {
                    $model->setAttribute('created_by', $userId);
                }
                if (Schema::hasColumn($table, 'updated_by') && empty($model->getAttribute('updated_by'))) {
                    $model->setAttribute('updated_by', $userId);
                }
            }

            if (Schema::hasColumn($table, 'branch_id') && empty($model->getAttribute('branch_id'))) {
                $user = Auth::user();
                $branchId = ($user !== null && $user->branch_id !== null)
                    ? $user->branch_id
                    : Branch::query()->where('is_default', true)->value('id');
                if ($branchId !== null) {
                    $model->setAttribute('branch_id', $branchId);
                }
            }
        });

        static::updating(function (Model $model): void {
            $userId = Auth::id();
            if ($userId !== null && Schema::hasColumn($model->getTable(), 'updated_by')) {
                $model->setAttribute('updated_by', $userId);
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logUnguarded()
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
