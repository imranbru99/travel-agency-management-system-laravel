<?php

namespace App\Modules\System\Services;

use App\Modules\System\Enums\RoleName;

final class PermissionRegistry
{
    /**
     * @return array<string, list<string>>
     */
    public static function modules(): array
    {
        return [
            'dashboard' => ['view'],
            'customers' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'leads' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'follow_ups' => ['view', 'view_any', 'create', 'edit', 'delete'],
            'quotations' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'visa' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'visa_master' => ['view', 'create', 'edit', 'delete'],
            'umrah' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'tour_packages' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'tour_bookings' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'hotels' => ['view', 'create', 'edit', 'delete'],
            'hotel_bookings' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'ticket_sales' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'invoices' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'receipts' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'suppliers' => ['view', 'view_any', 'create', 'edit', 'delete', 'export'],
            'supplier_bills' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'expenses' => ['view', 'view_any', 'create', 'edit', 'delete', 'approve', 'export'],
            'accounts' => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
            'cash_closings' => ['view', 'create', 'edit', 'approve'],
            'commissions' => ['view', 'create', 'edit', 'approve', 'export'],
            'reports' => ['view', 'export'],
            'approvals' => ['view', 'approve'],
            'cms' => ['view', 'create', 'edit', 'delete'],
            'blog' => ['view', 'create', 'edit', 'delete'],
            'notifications_templates' => ['view', 'create', 'edit', 'delete'],
            'imports' => ['view', 'create'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            'branches' => ['view', 'create', 'edit', 'delete'],
            'settings' => ['view', 'edit'],
            'backups' => ['view', 'create', 'delete'],
            'activity_logs' => ['view', 'export'],
            'supplier_statement' => ['view', 'export'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function allPermissions(): array
    {
        $permissions = [];
        foreach (self::modules() as $module => $actions) {
            foreach ($actions as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }

        return $permissions;
    }

    /**
     * @param  list<string>  $modules
     * @param  list<string>|null  $onlyActions
     * @return list<string>
     */
    private static function forModules(array $modules, ?array $onlyActions = null): array
    {
        $all = self::modules();
        $result = [];
        foreach ($modules as $module) {
            if (! isset($all[$module])) {
                continue;
            }
            foreach ($all[$module] as $action) {
                if ($onlyActions === null || in_array($action, $onlyActions, true)) {
                    $result[] = "{$module}.{$action}";
                }
            }
        }

        return $result;
    }

    /**
     * @return array<string, list<string>>
     */
    public static function rolePermissionsMap(): array
    {
        $all = self::allPermissions();

        $ownerExcluded = [
            'settings.edit',
            'roles.create', 'roles.edit', 'roles.delete',
            'users.create', 'users.edit', 'users.delete',
            'branches.create', 'branches.edit', 'branches.delete',
            'backups.create', 'backups.delete',
        ];
        $ownerPermissions = array_values(array_filter(
            $all,
            function (string $perm) use ($ownerExcluded): bool {
                if (in_array($perm, $ownerExcluded, true)) {
                    return false;
                }
                $parts = explode('.', $perm);
                $action = $parts[1] ?? '';

                return in_array($action, ['view', 'view_any', 'approve', 'export'], true);
            }
        ));

        $managerPermissions = array_values(array_filter(
            $all,
            fn (string $perm): bool => ! str_starts_with($perm, 'roles.')
                && ! str_starts_with($perm, 'backups.')
                && $perm !== 'settings.edit'
        ));

        return [
            RoleName::SUPER_ADMIN->value => $all,

            RoleName::OWNER->value => $ownerPermissions,

            RoleName::MANAGER->value => $managerPermissions,

            RoleName::ACCOUNTANT->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules([
                    'invoices', 'receipts', 'suppliers', 'supplier_bills',
                    'expenses', 'accounts', 'cash_closings', 'commissions',
                    'reports', 'ticket_sales', 'imports',
                ]),
                self::forModules(['customers', 'visa', 'umrah', 'tour_bookings', 'hotel_bookings'], ['view', 'view_any', 'export']),
                ['approvals.view']
            ))),

            RoleName::VISA_OFFICER->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['visa'], ['view', 'view_any', 'create', 'edit', 'export']),
                self::forModules(['visa_master'], ['view', 'create', 'edit']),
                self::forModules(['customers'], ['view', 'view_any', 'create', 'edit']),
                self::forModules(['leads', 'follow_ups', 'quotations'], ['view', 'view_any']),
                ['imports.view', 'imports.create', 'reports.view']
            ))),

            RoleName::UMRAH_OFFICER->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['umrah'], ['view', 'view_any', 'create', 'edit', 'export']),
                self::forModules(['customers'], ['view', 'view_any', 'create', 'edit']),
                self::forModules(['suppliers', 'hotels'], ['view', 'view_any']),
                ['imports.view', 'imports.create', 'reports.view']
            ))),

            RoleName::HOTEL_PACKAGE_EXECUTIVE->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['hotels', 'hotel_bookings', 'tour_packages', 'tour_bookings'], ['view', 'view_any', 'create', 'edit', 'export']),
                self::forModules(['customers', 'quotations'], ['view', 'view_any', 'create', 'edit']),
                self::forModules(['suppliers'], ['view', 'view_any']),
                ['reports.view']
            ))),

            RoleName::SALES_EXECUTIVE->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['customers', 'leads', 'follow_ups', 'quotations'], ['view', 'create', 'edit']),
                self::forModules(['visa', 'umrah', 'tour_bookings', 'hotel_bookings', 'ticket_sales'], ['view', 'create']),
                self::forModules(['tour_packages', 'hotels', 'visa_master'], ['view']),
                self::forModules(['invoices', 'receipts'], ['view', 'create'])
            ))),

            RoleName::TELECALLER->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['leads', 'follow_ups'], ['view', 'create', 'edit']),
                self::forModules(['customers'], ['view', 'create']),
                self::forModules(['tour_packages', 'umrah', 'visa_master'], ['view'])
            ))),

            RoleName::CONTENT_MANAGER->value => array_values(array_unique(array_merge(
                ['dashboard.view'],
                self::forModules(['cms', 'blog']),
                self::forModules(['tour_packages', 'umrah', 'visa_master'], ['view', 'view_any', 'edit'])
            ))),

            RoleName::CUSTOMER->value => [],

            RoleName::SUPPLIER->value => [
                'dashboard.view',
                'supplier_statement.view',
                'supplier_statement.export',
            ],
        ];
    }
}
