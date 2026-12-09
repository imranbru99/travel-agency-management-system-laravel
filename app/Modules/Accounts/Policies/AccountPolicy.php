<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class AccountPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'accounts';
    }
}
