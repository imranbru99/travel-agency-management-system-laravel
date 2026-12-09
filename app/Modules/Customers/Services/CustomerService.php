<?php

namespace App\Modules\Customers\Services;

use App\Modules\Customers\Models\Customer;
use App\Modules\System\Support\SensitiveHash;
use Illuminate\Support\Collection;

class CustomerService
{
    /**
     * Find potential duplicate customers by normalized phone or passport hash.
     *
     * @return Collection<int, Customer>
     */
    public function findDuplicates(?string $phone = null, ?string $passportNumber = null, ?int $ignoreId = null): Collection
    {
        $query = Customer::query();
        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        $passportHash = SensitiveHash::make($passportNumber);
        $cleanPhone = $phone !== null ? preg_replace('/\s+/', '', trim($phone)) : null;
        $phoneVariants = [];
        if (filled($cleanPhone)) {
            $phoneVariants[] = $cleanPhone;
            $digitsOnly = ltrim((string) $cleanPhone, '+');
            $phoneVariants[] = $digitsOnly;
            $phoneVariants[] = '+'.$digitsOnly;
        }

        if ($phoneVariants === [] && blank($passportHash)) {
            return collect();
        }

        return $query->where(function ($q) use ($phoneVariants, $passportHash): void {
            if ($phoneVariants !== []) {
                $q->orWhereIn('phone', array_values(array_unique($phoneVariants)));
            }
            if (filled($passportHash)) {
                $q->orWhere('passport_hash', $passportHash);
            }
        })->get();
    }
}
