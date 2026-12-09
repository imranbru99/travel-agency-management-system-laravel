<?php

namespace App\Modules\Suppliers\Policies;

use App\Modules\System\Policies\BasePolicy;

class SupplierPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'suppliers';
    }
}
