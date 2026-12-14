<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHistoryTimeline;

use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\CreateTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\DeleteTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\GetAllTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\GetTempleHistoryTimelineDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\UpdateTempleHistoryTimelineUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleHistoryTimeline\TempleHistoryTimelineRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleHistoryTimeline\TempleHistoryTimelineViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleHistoryTimelineController extends Controller
{
    public function __construct(
        protected readonly CreateTempleHistoryTimelineUseCase $createUseCase,
        protected readonly GetAllTempleHistoryTimelineUseCase $getAllUseCase,
        protected readonly GetTempleHistoryTimelineDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleHistoryTimelineUseCase $updateUseCase,
        protected readonly DeleteTempleHistoryTimelineUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TempleHistoryTimelineViewModel::fromEntity($entity), $entities);

        return view('pages.admin.temple-history-timeline.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleHistoryTimelineRequest $request): RedirectResponse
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
        $viewModel = TempleHistoryTimelineViewModel::fromEntity($entity);

        return view('pages.admin.temple-history-timeline.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleHistoryTimelineRequest $request, int $id): RedirectResponse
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
