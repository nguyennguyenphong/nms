<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser;

use App\Modules\Admin\Application\UseCases\RoleUser\CreateRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\DeleteRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\GetAllRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\GetRoleUserDetailUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\UpdateRoleUserUseCase;
use App\Modules\Admin\Presentation\Http\Requests\RoleUser\RoleUserRequest;
use App\Modules\Admin\Presentation\ViewModels\RoleUser\RoleUserViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class RoleUserController extends Controller
{
    protected CreateRoleUserUseCase $createUseCase;

    protected GetAllRoleUserUseCase $getAllUseCase;

    protected GetRoleUserDetailUseCase $getDetailUseCase;

    protected UpdateRoleUserUseCase $updateUseCase;

    protected DeleteRoleUserUseCase $deleteUseCase;

    public function __construct(
        CreateRoleUserUseCase $createUseCase,
        GetAllRoleUserUseCase $getAllUseCase,
        GetRoleUserDetailUseCase $getDetailUseCase,
        UpdateRoleUserUseCase $updateUseCase,
        DeleteRoleUserUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => RoleUserViewModel::fromEntity($e), $entities);

        return view('pages.admin.role-user.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(RoleUserRequest $request): RedirectResponse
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
        $viewModel = RoleUserViewModel::fromEntity($entity);

        return view('pages.admin.role-user.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(RoleUserRequest $request, int $id): RedirectResponse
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
