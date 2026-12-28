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
     * Grant default menu visibility:
     * - `superadmin` and `admin` roles -> `admin` guard menus
     * - `buddhist` and `user` (client) roles -> `web` guard menus
     */
    public function run(): void
    {
        $adminRoles = Role::query()->whereIn('role_name', ['superadmin', 'admin'])->get();
        $adminMenus = TempleMenu::query()->where('guard_name', 'admin')->get();

        foreach ($adminRoles as $role) {
            foreach ($adminMenus as $menu) {
                RoleMenuPermission::query()->firstOrCreate(
                    ['role_id' => $role->id, 'menu_id' => $menu->id],
                    ['can_view' => true, 'is_active' => true]
                );
            }
        }

        $clientRoles = Role::query()->whereIn('role_name', ['buddhist', 'user'])->get();
        $webMenus = TempleMenu::query()->where('guard_name', 'web')->get();

        foreach ($clientRoles as $role) {
            foreach ($webMenus as $menu) {
                RoleMenuPermission::query()->firstOrCreate(
                    ['role_id' => $role->id, 'menu_id' => $menu->id],
                    ['can_view' => true, 'is_active' => true]
                );
            }
        }

        app(AdminMenuService::class)->clearCache();
    }
}
