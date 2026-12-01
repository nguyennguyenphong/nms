<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Modules\Admin\Presentation\Http\Requests\Permission\GantPermissionForRoleRequest;
use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\Services\Role\RoleService;
use App\Models\Permissions;
use App\Models\Role;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class PermissionRoleController extends Controller
{
    //
    public function __construct(
        protected PermissionRoleService $service
    ) {}

    //
    public function getPermissions(int $roleId)
    {
        $permissionIds = DB::table('permission_roles')
            ->where('role_id', $roleId)
            ->pluck('permission_id');

        return response()->json([
            'permissions' => $permissionIds,
        ]);
    }

    //
    public function edit(RoleService $service)
    {
        $roles = Role::all();
        $permissions = Permissions::all();

        return view('pages.admin.account.gant', compact(
            'roles',
            'permissions'
        ));
    }

    // Save permission
    public function store(GantPermissionForRoleRequest $request)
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
