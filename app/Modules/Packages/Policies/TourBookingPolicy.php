<?php

namespace App\Modules\Packages\Policies;

use App\Modules\System\Policies\BasePolicy;

class TourBookingPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'tour_bookings';
    }
}
