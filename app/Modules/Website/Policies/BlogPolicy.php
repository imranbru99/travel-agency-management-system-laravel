<?php

namespace App\Modules\Website\Policies;

use App\Modules\System\Policies\BasePolicy;

class BlogPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'blog';
    }
}
