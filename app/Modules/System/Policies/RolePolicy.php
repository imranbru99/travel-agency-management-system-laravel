<?php

namespace App\Modules\System\Policies;

class RolePolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'roles';
    }
}
