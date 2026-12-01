<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Role;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Role\CreateRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\DeleteRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\GetAllRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\GetRoleDetailUseCase;
use App\Modules\Admin\Application\UseCases\Role\UpdateRoleUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Role\RoleRequest;
use App\Modules\Admin\Presentation\ViewModels\Role\RoleViewModel;
use Illuminate\Http\RedirectResponse;

class RoleController extends Controller
{
    protected CreateRoleUseCase $createUseCase;

    protected GetAllRoleUseCase $getAllUseCase;

    protected GetRoleDetailUseCase $getDetailUseCase;

    protected UpdateRoleUseCase $updateUseCase;

    protected DeleteRoleUseCase $deleteUseCase;

    public function __construct(
        CreateRoleUseCase $createUseCase,
        GetAllRoleUseCase $getAllUseCase,
        GetRoleDetailUseCase $getDetailUseCase,
        UpdateRoleUseCase $updateUseCase,
        DeleteRoleUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => RoleViewModel::fromEntity($e), $entities);

        return view('pages.admin.role.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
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
        $viewModel = RoleViewModel::fromEntity($entity);

        return view('pages.admin.role.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(RoleRequest $request, int $id): RedirectResponse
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
