<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole;

use App\Modules\Admin\Application\UseCases\PermissionRole\CreatePermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\DeletePermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\GetAllPermissionRoleUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\GetPermissionRoleDetailUseCase;
use App\Modules\Admin\Application\UseCases\PermissionRole\UpdatePermissionRoleUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PermissionRole\PermissionRoleRequest;
use App\Modules\Admin\Presentation\ViewModels\PermissionRole\PermissionRoleViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PermissionRoleController extends Controller
{
    protected CreatePermissionRoleUseCase $createUseCase;

    protected GetAllPermissionRoleUseCase $getAllUseCase;

    protected GetPermissionRoleDetailUseCase $getDetailUseCase;

    protected UpdatePermissionRoleUseCase $updateUseCase;

    protected DeletePermissionRoleUseCase $deleteUseCase;

    public function __construct(
        CreatePermissionRoleUseCase $createUseCase,
        GetAllPermissionRoleUseCase $getAllUseCase,
        GetPermissionRoleDetailUseCase $getDetailUseCase,
        UpdatePermissionRoleUseCase $updateUseCase,
        DeletePermissionRoleUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getAllUseCase = $getAllUseCase;
        $this->getDetailUseCase = $getDetailUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function index()
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($e) => PermissionRoleViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
