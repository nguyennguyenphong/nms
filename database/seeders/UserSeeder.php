<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $username = config('admin.bootstrap_admin.username');
        $email = config('admin.bootstrap_admin.email');
        $password = config('admin.bootstrap_admin.password');

        if (! is_string($username) || trim($username) === '') {
            throw new InvalidArgumentException('Set ADMIN_BOOTSTRAP_USERNAME before seeding the administrator.');
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Set a valid ADMIN_BOOTSTRAP_EMAIL before seeding the administrator.');
        }

        if (! is_string($password) || strlen($password) < 12) {
            throw new InvalidArgumentException('Set an ADMIN_BOOTSTRAP_PASSWORD with at least 12 characters.');
        }

        DB::transaction(function () use ($username, $email, $password): void {
            $user = new User;
            $admin = User::firstOrCreate(
                ['email' => $email],
                [
                    'code' => generate_external_code($user, 'code'),
                    'username' => $username,
                    'password' => Hash::make($password),
                    'is_active' => 1,
                    'email_verified_at' => now(),
                ]
            );

            $superAdminRole = Role::where('role_name', 'superadmin')->firstOrFail();

            DB::table('role_user')->updateOrInsert(
                [
                    'user_id' => $admin->id,
                    'role_id' => $superAdminRole->id,
                ],
                [
                    'assigned_at' => now(),
                    'assigned_by' => $admin->id,
                    'revoked_at' => null,
                    'revoked_by' => null,
                    'is_active' => 1,
                    'updated_by' => $admin->id,
                    'created_by' => $admin->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });

        $this->command?->info('Configured bootstrap administrator is ready.');
    }
}
