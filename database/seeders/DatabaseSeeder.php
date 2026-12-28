<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            PermissionRoleSeeder::class,
            ModelSeeder::class,
            PermissionModelSeeder::class,
            TempleMenuSeeder::class,
            WebTempleMenuSeeder::class,
            RoleMenuPermissionSeeder::class,
            DonationFundSeeder::class,
            SettingSeeder::class,
            PageSeeder::class,
        ]);
    }
}
