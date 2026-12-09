<?php

namespace App\Modules\Leads\Policies;

use App\Modules\System\Policies\BasePolicy;

class FollowUpPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'follow_ups';
    }
}
