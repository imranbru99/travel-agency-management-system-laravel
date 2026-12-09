<?php

namespace App\Modules\Visa\Policies;

use App\Modules\System\Policies\BasePolicy;

class VisaFilePolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'visa';
    }

    protected function ownerColumns(): array
    {
        return ['officer_id', 'created_by'];
    }
}
