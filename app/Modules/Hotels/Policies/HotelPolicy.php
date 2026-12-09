<?php

namespace App\Modules\Hotels\Policies;

use App\Modules\System\Policies\BasePolicy;

class HotelPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'hotels';
    }
}
