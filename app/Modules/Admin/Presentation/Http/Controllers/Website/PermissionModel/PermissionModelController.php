<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionModel;

use App\Modules\Admin\Application\UseCases\PermissionModel\CreatePermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\DeletePermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\GetAllPermissionModelUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\GetPermissionModelDetailUseCase;
use App\Modules\Admin\Application\UseCases\PermissionModel\UpdatePermissionModelUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PermissionModel\PermissionModelRequest;
use App\Modules\Admin\Presentation\ViewModels\PermissionModel\PermissionModelViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PermissionModelController extends Controller
{
    protected CreatePermissionModelUseCase $createUseCase;

    protected GetAllPermissionModelUseCase $getAllUseCase;

    protected GetPermissionModelDetailUseCase $getDetailUseCase;

    protected UpdatePermissionModelUseCase $updateUseCase;

    protected DeletePermissionModelUseCase $deleteUseCase;

    public function __construct(
        CreatePermissionModelUseCase $createUseCase,
        GetAllPermissionModelUseCase $getAllUseCase,
        GetPermissionModelDetailUseCase $getDetailUseCase,
        UpdatePermissionModelUseCase $updateUseCase,
        DeletePermissionModelUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PermissionModelViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = PermissionModelViewModel::fromEntity($entity);

        return view('pages.admin.permission-model.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionModelRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($code, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(string $code): RedirectResponse
    {
        $this->deleteUseCase->execute($code);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
