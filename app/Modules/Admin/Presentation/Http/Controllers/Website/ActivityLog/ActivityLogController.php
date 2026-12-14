<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ActivityLog;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\ActivityLog\CreateActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\DeleteActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\GetActivityLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\GetAllActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\UpdateActivityLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ActivityLog\ActivityLogRequest;
use App\Modules\Admin\Presentation\ViewModels\ActivityLog\ActivityLogViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Activity Logs.
 */
class ActivityLogController extends Controller
{
    public function __construct(
        protected readonly CreateActivityLogUseCase $createUseCase,
        protected readonly GetAllActivityLogUseCase $getAllUseCase,
        protected readonly GetActivityLogDetailUseCase $getDetailUseCase,
        protected readonly UpdateActivityLogUseCase $updateUseCase,
        protected readonly DeleteActivityLogUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => ActivityLogViewModel::fromEntity($entity), $entities);

        return view('pages.admin.activity-log.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(ActivityLogRequest $request): RedirectResponse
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
        $viewModel = ActivityLogViewModel::fromEntity($entity);

        return view('pages.admin.activity-log.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ActivityLogRequest $request, int $id): RedirectResponse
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
