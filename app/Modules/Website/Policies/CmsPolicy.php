<?php

namespace App\Modules\Website\Policies;

use App\Modules\System\Policies\BasePolicy;

class CmsPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'cms';
    }
}
