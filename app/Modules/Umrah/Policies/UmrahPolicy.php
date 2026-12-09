<?php

namespace App\Modules\Umrah\Policies;

use App\Modules\System\Policies\BasePolicy;

class UmrahPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'umrah';
    }
}
