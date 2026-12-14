<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\SecurityLog;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\SecurityLog\CreateSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\DeleteSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\GetAllSecurityLogUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\GetSecurityLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\SecurityLog\UpdateSecurityLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\SecurityLog\SecurityLogRequest;
use App\Modules\Admin\Presentation\ViewModels\SecurityLog\SecurityLogViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SecurityLogController extends Controller
{
    public function __construct(
        protected readonly CreateSecurityLogUseCase $createUseCase,
        protected readonly GetAllSecurityLogUseCase $getAllUseCase,
        protected readonly GetSecurityLogDetailUseCase $getDetailUseCase,
        protected readonly UpdateSecurityLogUseCase $updateUseCase,
        protected readonly DeleteSecurityLogUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => SecurityLogViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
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
