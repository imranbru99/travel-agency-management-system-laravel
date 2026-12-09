<?php

namespace App\Modules\Leads\Policies;

use App\Modules\System\Policies\BasePolicy;

class QuotationPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'quotations';
    }
}
