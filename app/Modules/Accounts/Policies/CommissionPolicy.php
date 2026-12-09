<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class CommissionPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'commissions';
    }
}
