<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Permission;

use App\Modules\Admin\Application\UseCases\Permission\CreatePermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\DeletePermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\GetAllPermissionUseCase;
use App\Modules\Admin\Application\UseCases\Permission\GetPermissionDetailUseCase;
use App\Modules\Admin\Application\UseCases\Permission\UpdatePermissionUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Permission\PermissionRequest;
use App\Modules\Admin\Presentation\ViewModels\Permission\PermissionViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PermissionController extends Controller
{
    protected CreatePermissionUseCase $createUseCase;

    protected GetAllPermissionUseCase $getAllUseCase;

    protected GetPermissionDetailUseCase $getDetailUseCase;

    protected UpdatePermissionUseCase $updateUseCase;

    protected DeletePermissionUseCase $deleteUseCase;

    public function __construct(
        CreatePermissionUseCase $createUseCase,
        GetAllPermissionUseCase $getAllUseCase,
        GetPermissionDetailUseCase $getDetailUseCase,
        UpdatePermissionUseCase $updateUseCase,
        DeletePermissionUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PermissionViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
