<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class CashClosingPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'cash_closings';
    }
}
