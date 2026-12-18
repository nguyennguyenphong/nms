<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Illuminate\Database\Seeder;

class RoleMenuPermissionSeeder extends Seeder
{
    /**
     * Grant default admin menu visibility to superadmin and admin roles.
     */
    public function run(): void
    {
        $roles = Role::query()->whereIn('role_name', ['superadmin', 'admin'])->get();
        $menus = TempleMenu::query()->where('guard_name', 'admin')->get();

        foreach ($roles as $role) {
            foreach ($menus as $menu) {
                RoleMenuPermission::query()->firstOrCreate(
                    ['role_id' => $role->id, 'menu_id' => $menu->id],
                    ['can_view' => true, 'is_active' => true]
                );
            }
        }

        app(AdminMenuService::class)->clearCache();
    }
}
