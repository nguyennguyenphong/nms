<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PermissionRole\CreatePermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\DeletePermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\GetAllPermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\GetPermissionRoleDetailUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\UpdatePermissionRoleUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PermissionRole\PermissionRoleRequest;
use App\Modules\Admin\Presentation\ViewModels\PermissionRole\PermissionRoleViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Permission Roles.
 */
class PermissionRoleController extends Controller
{
    public function __construct(
        protected readonly CreatePermissionRoleUseCase $createUseCase,
        protected readonly GetAllPermissionRoleUseCase $getAllUseCase,
        protected readonly GetPermissionRoleDetailUseCase $getDetailUseCase,
        protected readonly UpdatePermissionRoleUseCase $updateUseCase,
        protected readonly DeletePermissionRoleUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PermissionRoleViewModel::fromEntity($entity), $entities);

        return view('pages.admin.permission-role.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PermissionRoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(int $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = PermissionRoleViewModel::fromEntity($entity);

        return view('pages.admin.permission-role.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionRoleRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($id, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->deleteUseCase->execute($id);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
