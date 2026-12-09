<?php

namespace App\Modules\Settings\Policies;

use App\Modules\System\Policies\BasePolicy;

class BranchPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'branches';
    }
}
