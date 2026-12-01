<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Permissions;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Permissions\CreatePermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\DeletePermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\GetAllPermissionsUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\GetPermissionsDetailUseCase;
use App\Modules\Admin\Application\UseCases\Permissions\UpdatePermissionsUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Permissions\PermissionsRequest;
use App\Modules\Admin\Presentation\ViewModels\Permissions\PermissionsViewModel;
use Illuminate\Http\RedirectResponse;

class PermissionsController extends Controller
{
    protected CreatePermissionsUseCase $createUseCase;

    protected GetAllPermissionsUseCase $getAllUseCase;

    protected GetPermissionsDetailUseCase $getDetailUseCase;

    protected UpdatePermissionsUseCase $updateUseCase;

    protected DeletePermissionsUseCase $deleteUseCase;

    public function __construct(
        CreatePermissionsUseCase $createUseCase,
        GetAllPermissionsUseCase $getAllUseCase,
        GetPermissionsDetailUseCase $getDetailUseCase,
        UpdatePermissionsUseCase $updateUseCase,
        DeletePermissionsUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PermissionsViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = PermissionsViewModel::fromEntity($entity);

        return view('pages.admin.permissions.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PermissionsRequest $request, string $code): RedirectResponse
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
