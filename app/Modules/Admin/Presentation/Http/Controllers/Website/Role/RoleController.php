<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Role;

use App\Modules\Admin\Application\UseCases\Role\CreateRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\DeleteRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\GetAllRoleUseCase;
use App\Modules\Admin\Application\UseCases\Role\GetRoleDetailUseCase;
use App\Modules\Admin\Application\UseCases\Role\UpdateRoleUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Role\RoleRequest;
use App\Modules\Admin\Presentation\ViewModels\Role\RoleViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected readonly CreateRoleUseCase $createUseCase,
        protected readonly GetAllRoleUseCase $getAllUseCase,
        protected readonly GetRoleDetailUseCase $getDetailUseCase,
        protected readonly UpdateRoleUseCase $updateUseCase,
        protected readonly DeleteRoleUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => RoleViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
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
