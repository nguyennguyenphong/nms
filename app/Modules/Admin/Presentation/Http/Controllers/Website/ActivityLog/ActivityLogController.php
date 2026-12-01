<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ActivityLog;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\ActivityLog\CreateActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\DeleteActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\GetActivityLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\GetAllActivityLogUseCase;
use App\Modules\Admin\Application\UseCases\ActivityLog\UpdateActivityLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ActivityLog\ActivityLogRequest;
use App\Modules\Admin\Presentation\ViewModels\ActivityLog\ActivityLogViewModel;
use Illuminate\Http\RedirectResponse;

class ActivityLogController extends Controller
{
    protected CreateActivityLogUseCase $createUseCase;

    protected GetAllActivityLogUseCase $getAllUseCase;

    protected GetActivityLogDetailUseCase $getDetailUseCase;

    protected UpdateActivityLogUseCase $updateUseCase;

    protected DeleteActivityLogUseCase $deleteUseCase;

    public function __construct(
        CreateActivityLogUseCase $createUseCase,
        GetAllActivityLogUseCase $getAllUseCase,
        GetActivityLogDetailUseCase $getDetailUseCase,
        UpdateActivityLogUseCase $updateUseCase,
        DeleteActivityLogUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => ActivityLogViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = ActivityLogViewModel::fromEntity($entity);

        return view('pages.admin.activity-log.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ActivityLogRequest $request, string $code): RedirectResponse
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
