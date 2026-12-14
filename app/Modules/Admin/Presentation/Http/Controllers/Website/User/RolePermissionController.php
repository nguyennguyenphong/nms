<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\User;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Application\Services\PermissionRole\PermissionRoleService;
use App\Modules\Admin\Application\Services\User\UserRoleService;
use App\Modules\Admin\Presentation\Http\Requests\Permission\GantPermissionForRoleRequest;
use App\Modules\Admin\Presentation\Http\Requests\User\AssignRoleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function __construct(
        protected readonly PermissionRoleService $permissionRoleService,
        protected readonly UserRoleService $userRoleService,
    ) {}

    public function gant(Request $request): View
    {
        // Get all permissions grouped by their category or prefix
        $permissions = Permission::all();
        $userItems = User::all();
        $roles = Role::all();

        return view('pages.admin.user.gant', compact('roles', 'permissions', 'userItems'));
    }

    public function getPermissions(int $roleId): JsonResponse
    {
        $permissionIds = DB::table('permission_roles')
            ->where('role_id', $roleId)
            ->pluck('permission_id');

        return response()->json([
            'permissions' => $permissionIds,
        ]);
    }

    public function storePermissions(GantPermissionForRoleRequest $request): RedirectResponse
    {
        $this->permissionRoleService->syncPermissions(
            $request->role_id,
            $request->permissions ?? []
        );

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật quyền cho vai trò thành công',
        ]);
    }

    public function getUserRole(User $user): JsonResponse
    {
        $role = $this->userRoleService->getUserRole($user->id);

        return response()->json([
            'role_id' => $role?->id,
        ]);
    }

    public function assignRole(AssignRoleRequest $request): RedirectResponse
    {
        $currentAdminId = Auth::id();

        $this->userRoleService->assignRole(
            $request->user_id,
            $request->role,
            $currentAdminId
        );

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Gán vai trò thành công',
        ]);
    }
}
