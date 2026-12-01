<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::table('role_user')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::transaction(function () {
            $userInstance = new User;

            $admin = User::create([
                'code' => generate_external_code($userInstance, 'code'),
                'username' => 'systemadmin',
                'email' => 'phongnguyen.050503@gmail.com',
                'password' => Hash::make('IkmGgf5O31A0'),
                'is_active' => 1,
                'email_verified_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ]);

            $superAdminRole = Role::where('role_name', '=', 'superadmin', 'and')->first();

            if ($superAdminRole) {
                DB::table('role_user')->insert([
                    'user_id' => $admin->id,
                    'role_id' => $superAdminRole->id,
                    'assigned_at' => now(),
                    'assigned_by' => $admin->id,
                    'is_active' => 1,
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->command->info('User "phongnguyen.050503@gmail.com" with password "password123@" created and assigned superadmin role!');
    }
}
