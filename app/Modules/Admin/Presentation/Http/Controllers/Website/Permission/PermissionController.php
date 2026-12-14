<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Permission;

use App\Modules\Admin\Application\UseCases\Permission\CreatePermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\DeletePermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\GetAllPermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\GetPermissionDetailUseCase;
use App\Modules\Admin\Application\UseCases\Permission\UpdatePermissionUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Permission\PermissionRequest;
use App\Modules\Admin\Presentation\ViewModels\Permission\PermissionViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Permissions.
 */
class PermissionController extends Controller
{
    public function __construct(
        protected readonly CreatePermissionUseCase $createUseCase,
        protected readonly GetAllPermissionUseCase $getAllUseCase,
        protected readonly GetPermissionDetailUseCase $getDetailUseCase,
        protected readonly UpdatePermissionUseCase $updateUseCase,
        protected readonly DeletePermissionUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PermissionViewModel::fromEntity($entity), $entities);

        return view('pages.admin.permission.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PermissionRequest $request): RedirectResponse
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
        $viewModel = PermissionViewModel::fromEntity($entity);

        return view('pages.admin.permission.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($id, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }
}
