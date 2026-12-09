<?php

namespace App\Modules\Suppliers\Policies;

use App\Modules\System\Policies\BasePolicy;

class SupplierBillPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'supplier_bills';
    }
}
