<?php

namespace App\Modules\Accounts\Policies;

use App\Modules\System\Policies\BasePolicy;

class ReceiptPolicy extends BasePolicy
{
    protected function module(): string
    {
        return 'receipts';
    }

    protected function ownerColumns(): array
    {
        return ['received_by', 'created_by'];
    }
}
