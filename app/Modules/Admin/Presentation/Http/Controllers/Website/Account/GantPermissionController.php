<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Models\Permissions;
use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Presentation\Http\Requests\Role\RoleRequest;
use App\Modules\Admin\Presentation\Http\Requests\User\AssignRoleRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for granting permissions and assigning roles to users.
 */
class GantPermissionController extends Controller
{
    protected $roleService;

    protected $permissionService;

    protected $userService;

    protected $userRoleService;

    public function __construct() {}

    public function index(Request $request, int $page = 1): View|string
    {
        Paginator::currentPageResolver(function () use ($page): int {
            return $page;
        });

        $permissions = Permissions::all();
        $userItems = User::all();

        if ($request->ajax()) {
            return view(
                'pages.admin.account.items.tab-permission',
                compact('permissions')
            )->render();
        }

        $roles = Role::all();

        return view('pages.admin.account.gant', compact('roles', 'permissions', 'userItems'));
    }

    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        $this->roleService->update($id, $request->validated());

        return redirect()
            ->back()
            ->with('toast', [
                'message' => 'Cập nhật quyền thành công',
                'type' => 'success',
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
