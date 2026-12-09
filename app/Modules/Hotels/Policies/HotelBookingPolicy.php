<?php

namespace App\Modules\Hotels\Policies;

use App\Modules\System\Policies\BasePolicy;

class HotelBookingPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'hotel_bookings';
    }
}
