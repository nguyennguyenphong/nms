<?php

namespace Database\Seeders;

use App\Models\PermissionModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Nhớ use Model vào

class PermissionModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Disable foreign key constraints to clean up the table safely
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('permission_models')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Resolve the actor user ID (defaults to the first user found)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        // 3. Fetch all models and permissions from database to map them dynamically
        $models = DB::table('models')->select('id', 'display_name')->get();
        $permissions = DB::table('permissions')->select('id', 'resource')->get();

        // Group permissions by their resource for fast lookup inside loops
        $permissionsGroupedByResource = [];
        foreach ($permissions as $permission) {
            $permissionsGroupedByResource[$permission->resource][] = $permission->id;
        }

        $totalCreated = 0;

        // 4. Map permissions to their respective models based on resource name matching
        foreach ($models as $model) {
            $resourceName = $model->display_name; // e.g., "users", "temple_news"

            // Check if there are any generated permissions for this specific resource
            if (isset($permissionsGroupedByResource[$resourceName])) {
                foreach ($permissionsGroupedByResource[$resourceName] as $permissionId) {

                    $permissionModelInstance = new PermissionModel;

                    // Dùng Eloquent create() để tự động kích hoạt hàm boot() và generate_external_code() trong Model
                    PermissionModel::create([
                        'code' => generate_external_code($permissionModelInstance, 'code'),
                        'model_id' => $model->id,
                        'permission_id' => $permissionId,
                        'is_active' => 1,
                        'created_by' => $adminId,
                        'updated_by' => $adminId,
                    ]);

                    $totalCreated++;
                }
            }
        }

        // 5. Console output logging
        $this->command->info('--------------------------------------------------');
        $this->command->info(' [SUCCESS] Database "permission_models" reseeded successfully!');
        $this->command->line(" Total pivot relations established: {$totalCreated}");
        $this->command->info('--------------------------------------------------');
    }
}
