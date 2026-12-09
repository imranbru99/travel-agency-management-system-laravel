<?php

namespace App\Modules\System\Policies;

class UserPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'users';
    }
}
