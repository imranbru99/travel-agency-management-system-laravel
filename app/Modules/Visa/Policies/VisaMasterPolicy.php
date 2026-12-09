<?php

namespace App\Modules\Visa\Policies;

use App\Modules\System\Policies\BasePolicy;

class VisaMasterPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'visa_master';
    }
}
