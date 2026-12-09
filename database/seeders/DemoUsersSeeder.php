<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Settings\Models\Branch;
use App\Modules\System\Enums\RoleName;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $branchId = Branch::query()->where('is_default', true)->value('id');
        $password = Hash::make('Password@123');

        $demoUsers = [
            ['Super Admin', 'admin@safaralbarakah.com', '+8801711000001', RoleName::SUPER_ADMIN, 100, 0],
            ['Md. Rafiqul Islam (Director)', 'owner@safaralbarakah.com', '+8801711000002', RoleName::OWNER, 50, 0],
            ['Tanvir Ahmed (Manager)', 'manager@safaralbarakah.com', '+8801711000003', RoleName::MANAGER, 15, 1.5],
            ['Farhana Yasmin (Accountant)', 'accountant@safaralbarakah.com', '+8801711000004', RoleName::ACCOUNTANT, 5, 0],
            ['Mahmudul Hasan (Visa Officer)', 'visa@safaralbarakah.com', '+8801711000005', RoleName::VISA_OFFICER, 5, 2.0],
            ['Hafez Abdullah Al-Mamun (Umrah)', 'umrah@safaralbarakah.com', '+8801711000006', RoleName::UMRAH_OFFICER, 5, 2.5],
            ['Nusrat Jahan (Hotel & Tours)', 'packages@safaralbarakah.com', '+8801711000007', RoleName::HOTEL_PACKAGE_EXECUTIVE, 5, 2.0],
            ['Sajidul Karim (Sales Executive)', 'sales@safaralbarakah.com', '+8801711000008', RoleName::SALES_EXECUTIVE, 5, 3.0],
            ['Rukaiya Sultana (Telecaller)', 'telecaller@safaralbarakah.com', '+8801711000009', RoleName::TELECALLER, 0, 1.0],
            ['Arifur Rahman (Content Manager)', 'content@safaralbarakah.com', '+8801711000010', RoleName::CONTENT_MANAGER, 0, 0],
            ['Dr. Kamal Uddin (Customer)', 'customer@safaralbarakah.com', '+8801711000011', RoleName::CUSTOMER, 0, 0],
            ['Al-Haramain Hospitality (Supplier)', 'supplier@safaralbarakah.com', '+8801711000012', RoleName::SUPPLIER, 0, 0],
        ];

        foreach ($demoUsers as [$name, $email, $phone, $role, $discountLimit, $commissionRate]) {
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'branch_id' => $branchId,
                    'name' => $name,
                    'phone' => $phone,
                    'locale' => 'en',
                    'is_active' => true,
                    'discount_limit_percent' => $discountLimit,
                    'commission_rate' => $commissionRate,
                    'email_verified_at' => now(),
                    'password' => $password,
                ]
            );

            $user->syncRoles([$role->value]);
        }
    }
}
