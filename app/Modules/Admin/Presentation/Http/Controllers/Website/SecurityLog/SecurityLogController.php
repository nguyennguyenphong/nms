<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\SecurityLog;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\SecurityLog\CreateSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\DeleteSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\GetAllSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\GetSecurityLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\UpdateSecurityLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\SecurityLog\SecurityLogRequest;
use App\Modules\Admin\Presentation\ViewModels\SecurityLog\SecurityLogViewModel;
use Illuminate\Http\RedirectResponse;

class SecurityLogController extends Controller
{
    protected CreateSecurityLogUseCase $createUseCase;

    protected GetAllSecurityLogUseCase $getAllUseCase;

    protected GetSecurityLogDetailUseCase $getDetailUseCase;

    protected UpdateSecurityLogUseCase $updateUseCase;

    protected DeleteSecurityLogUseCase $deleteUseCase;

    public function __construct(
        CreateSecurityLogUseCase $createUseCase,
        GetAllSecurityLogUseCase $getAllUseCase,
        GetSecurityLogDetailUseCase $getDetailUseCase,
        UpdateSecurityLogUseCase $updateUseCase,
        DeleteSecurityLogUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => SecurityLogViewModel::fromEntity($e), $entities);

        return view('pages.admin.security-log.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(SecurityLogRequest $request): RedirectResponse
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
        $viewModel = SecurityLogViewModel::fromEntity($entity);

        return view('pages.admin.security-log.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(SecurityLogRequest $request, int $id): RedirectResponse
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
