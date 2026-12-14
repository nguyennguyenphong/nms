<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Permissions;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Permissions\CreatePermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\DeletePermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\GetAllPermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\GetPermissionsDetailUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\UpdatePermissionsUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Permissions\PermissionsRequest;
use App\Modules\Admin\Presentation\ViewModels\Permissions\PermissionsViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Permissions resources.
 */
class PermissionsController extends Controller
{
    public function __construct(
        protected readonly CreatePermissionsUseCase $createUseCase,
        protected readonly GetAllPermissionsUseCase $getAllUseCase,
        protected readonly GetPermissionsDetailUseCase $getDetailUseCase,
        protected readonly UpdatePermissionsUseCase $updateUseCase,
        protected readonly DeletePermissionsUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PermissionsViewModel::fromEntity($entity), $entities);

        return view('pages.admin.permissions.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PermissionsRequest $request): RedirectResponse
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
        $viewModel = PermissionsViewModel::fromEntity($entity);

        return view('pages.admin.permissions.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionsRequest $request, int $id): RedirectResponse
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
