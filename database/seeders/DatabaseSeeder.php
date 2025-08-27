<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RolesTableSeeder::class,
            AdminsTableSeeder::class,
            UsersTableSeeder::class,
            PermissionTableSeeder::class,
            SettingTableSeeder::class,
            AmenityTableSeeder::class,
            CategoryTableSeeder::class,
            ListingTableSeeder::class,
            PageSeeder::class,
            FaqsSeeder::class,
        ]);
    }
}