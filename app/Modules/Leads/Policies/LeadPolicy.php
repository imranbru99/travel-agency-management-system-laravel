<?php

namespace App\Modules\Leads\Policies;

use App\Modules\System\Policies\BasePolicy;

class LeadPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'leads';
    }
}
