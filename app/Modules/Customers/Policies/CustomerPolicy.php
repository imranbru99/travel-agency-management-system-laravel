<?php

namespace App\Modules\Customers\Policies;

use App\Modules\System\Policies\BasePolicy;

class CustomerPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'customers';
    }
}
