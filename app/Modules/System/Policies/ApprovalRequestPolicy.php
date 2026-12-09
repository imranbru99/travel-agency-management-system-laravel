<?php

namespace App\Modules\System\Policies;

class ApprovalRequestPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'approvals';
    }
}
