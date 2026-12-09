<?php

namespace App\Modules\Tickets\Policies;

use App\Modules\System\Policies\BasePolicy;

class TicketSalePolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'ticket_sales';
    }
}
