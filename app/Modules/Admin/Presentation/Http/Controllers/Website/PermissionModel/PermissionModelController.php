<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionModel;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PermissionModel\CreatePermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\DeletePermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\GetAllPermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\GetPermissionModelDetailUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\UpdatePermissionModelUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PermissionModel\PermissionModelRequest;
use App\Modules\Admin\Presentation\ViewModels\PermissionModel\PermissionModelViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Permission Models.
 */
class PermissionModelController extends Controller
{
    public function __construct(
        protected readonly CreatePermissionModelUseCase $createUseCase,
        protected readonly GetAllPermissionModelUseCase $getAllUseCase,
        protected readonly GetPermissionModelDetailUseCase $getDetailUseCase,
        protected readonly UpdatePermissionModelUseCase $updateUseCase,
        protected readonly DeletePermissionModelUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PermissionModelViewModel::fromEntity($entity), $entities);

        return view('pages.admin.permission-model.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PermissionModelRequest $request): RedirectResponse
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
        $viewModel = PermissionModelViewModel::fromEntity($entity);

        return view('pages.admin.permission-model.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionModelRequest $request, int $id): RedirectResponse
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
