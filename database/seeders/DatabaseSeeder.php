<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SettingsAndBranchSeeder::class,
            DemoUsersSeeder::class,
            MasterDataSeeder::class,
            CrmDemoSeeder::class,
            AccountsAndSuppliersSeeder::class,
            VisaDemoSeeder::class,
            UmrahDemoSeeder::class,
            TourDemoSeeder::class,
            HotelAndTicketDemoSeeder::class,
            NotificationTemplatesSeeder::class,
            WebsiteCmsDemoSeeder::class,
        ]);
    }
}
