<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Models\Permissions;
use App\Models\Role;
use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Modules\Admin\Presentation\Http\Requests\Permission\GantPermissionForRoleRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

/**
 * Controller for managing role permissions in the account section.
 */
class PermissionRoleController extends Controller
{
    public function __construct(
        protected readonly PermissionRoleService $service
    ) {}

    public function getPermissions(int $roleId): JsonResponse
    {
        $permissionIds = DB::table('permission_roles')
            ->where('role_id', $roleId)
            ->pluck('permission_id');

        return response()->json([
            'permissions' => $permissionIds,
        ]);
    }

    public function edit(RoleService $service): View
    {
        $roles = Role::all();
        $permissions = Permissions::all();

        return view('pages.admin.account.gant', compact(
            'roles',
            'permissions'
        ));
    }

    public function store(GantPermissionForRoleRequest $request): RedirectResponse
    {
        $this->service->syncPermissions(
            $request->role_id,
            $request->permissions
        );

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật quyền cho vai trò thành công',
        ]);
    }
}
