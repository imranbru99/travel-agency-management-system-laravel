<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class InvoicePolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'invoices';
    }
}
