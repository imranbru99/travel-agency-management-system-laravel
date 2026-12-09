<?php

namespace App\Modules\System\Enums;

enum RoleName: string
{
    case SUPER_ADMIN = 'super_admin';
    case OWNER = 'owner_director';
    case MANAGER = 'manager';
    case ACCOUNTANT = 'accountant';
    case VISA_OFFICER = 'visa_officer';
    case UMRAH_OFFICER = 'umrah_officer';
    case HOTEL_PACKAGE_EXECUTIVE = 'hotel_package_executive';
    case SALES_EXECUTIVE = 'sales_executive';
    case TELECALLER = 'telecaller';
    case CONTENT_MANAGER = 'content_manager';
    case CUSTOMER = 'customer';
    case SUPPLIER = 'supplier';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::OWNER => 'Owner / Director',
            self::MANAGER => 'Manager',
            self::ACCOUNTANT => 'Accountant',
            self::VISA_OFFICER => 'Visa Officer',
            self::UMRAH_OFFICER => 'Umrah Officer',
            self::HOTEL_PACKAGE_EXECUTIVE => 'Hotel / Package Executive',
            self::SALES_EXECUTIVE => 'Sales / Counter Executive',
            self::TELECALLER => 'Telecaller / Lead Agent',
            self::CONTENT_MANAGER => 'Content Manager',
            self::CUSTOMER => 'Customer',
            self::SUPPLIER => 'Supplier',
        };
    }

    public function canAccessAdminPanel(): bool
    {
        return $this !== self::CUSTOMER;
    }

    /**
     * @return list<string>
     */
    public static function staffRoles(): array
    {
        return [
            self::SUPER_ADMIN->value,
            self::OWNER->value,
            self::MANAGER->value,
            self::ACCOUNTANT->value,
            self::VISA_OFFICER->value,
            self::UMRAH_OFFICER->value,
            self::HOTEL_PACKAGE_EXECUTIVE->value,
            self::SALES_EXECUTIVE->value,
            self::TELECALLER->value,
            self::CONTENT_MANAGER->value,
        ];
    }

    /**
     * @return list<string>
     */
    public static function approverRoles(): array
    {
        return [
            self::SUPER_ADMIN->value,
            self::OWNER->value,
            self::MANAGER->value,
        ];
    }
}
