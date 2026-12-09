<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class ExpensePolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'expenses';
    }
}
