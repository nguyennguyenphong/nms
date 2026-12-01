<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Disable foreign key constraints to clean up the table safely
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('permission_role')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Resolve the actor user ID (defaults to the first user found)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        // 3. Resolve or create a master administrative role (e.g., 'super_admin' or 'administrator')
        // We look for the first role, if empty, we create a default Administrator role inside this seeder safely
        $adminRole = DB::table('role')->first();

        if (! $adminRole) {
            $roleId = DB::table('role')->insertGetId([
                'role_name' => 'superadmin',
                'description' => 'Quyền cao nhất, quản lý toàn bộ hệ thống',
                'code' => 'SUPERADMIN',
                'is_system' => 1,
                'is_active' => 1,
                'created_by' => $adminId,
                'updated_by' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $roleId = $adminRole->id;
        }

        // 4. Fetch all available permission IDs to grant full access to this administrator role
        $permissionIds = DB::table('permissions')->pluck('id')->toArray();

        $permissionRoleRecords = [];
        $now = now();

        // 5. Compile the relationship dataset
        foreach ($permissionIds as $permissionId) {
            $permissionRoleRecords[] = [
                'role_id' => $roleId,
                'permission_id' => $permissionId,
                'is_active' => 1,
                'created_by' => $adminId,
                'updated_by' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 6. Batch processing: chunk inputs into sets of 50 to optimize query execution
        foreach (array_chunk($permissionRoleRecords, 50) as $chunk) {
            DB::table('permission_role')->insert($chunk);
        }

        // 7. Console output logging
        $totalCreated = count($permissionRoleRecords);
        $this->command->info('--------------------------------------------------');
        $this->command->info(' [SUCCESS] Database "permission_role" reseeded successfully!');
        $this->command->line(" Granted full access ({$totalCreated} permissions) to Role ID: {$roleId}");
        $this->command->info('--------------------------------------------------');
    }
}
