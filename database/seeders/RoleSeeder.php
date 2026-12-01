<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'role_name' => 'superadmin',
                'description' => 'Quyền cao nhất, quản lý toàn bộ hệ thống',
                'is_system' => 1,
                'is_active' => 1,
            ],
            [
                'role_name' => 'admin',
                'description' => 'Quản trị viên cấp 1, quyền quản lý toàn hệ thống trừ một số cài đặt nhạy cảm',
                'is_system' => 1,
                'is_active' => 1,
            ],
            [
                'role_name' => 'monk',
                'description' => 'Sư sãi của chùa, có quyền tạo và duyệt content',
                'is_system' => 0,
                'is_active' => 1,
            ],
            [
                'role_name' => 'editor',
                'description' => 'Có quyền tạo và cập nhật content, cần phê duyệt',
                'is_system' => 0,
                'is_active' => 1,
            ],
            [
                'role_name' => 'buddhist',
                'description' => 'Phật tử có tài khoản, có quyền bình luận, lưu yêu thích',
                'is_system' => 0,
                'is_active' => 1,
            ],
            [
                'role_name' => 'user',
                'description' => 'Độc giả không có tài khoản đăng nhập, chỉ xem content',
                'is_system' => 0,
                'is_active' => 1,
            ],
        ];

        $adminUser = User::first('id');
        $adminId = $adminUser ? $adminUser->id : 1;

        DB::transaction(function () use ($roles, $adminId) {
            foreach ($roles as $roleData) {
                $roleInstance = new Role;

                Role::firstOrCreate(
                    ['role_name' => $roleData['role_name']],
                    array_merge($roleData, [
                        'code' => generate_external_code($roleInstance, 'code'),
                        'created_by' => $adminId,
                        'updated_by' => $adminId,
                    ])
                );
            }
        });

        $this->command->info('Roles seeded successfully!');
    }
}
