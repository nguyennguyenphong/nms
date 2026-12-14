<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\RoleUser\CreateRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\DeleteRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\GetAllRoleUserUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\GetRoleUserDetailUseCase;
use App\Modules\Admin\Application\UseCases\RoleUser\UpdateRoleUserUseCase;
use App\Modules\Admin\Presentation\Http\Requests\RoleUser\RoleUserRequest;
use App\Modules\Admin\Presentation\ViewModels\RoleUser\RoleUserViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleUserController extends Controller
{
    public function __construct(
        protected readonly CreateRoleUserUseCase $createUseCase,
        protected readonly GetAllRoleUserUseCase $getAllUseCase,
        protected readonly GetRoleUserDetailUseCase $getDetailUseCase,
        protected readonly UpdateRoleUserUseCase $updateUseCase,
        protected readonly DeleteRoleUserUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => RoleUserViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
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
