<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHistoryTimeline;

use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\CreateTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\DeleteTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\GetAllTempleHistoryTimelineUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\GetTempleHistoryTimelineDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleHistoryTimeline\UpdateTempleHistoryTimelineUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleHistoryTimeline\TempleHistoryTimelineRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleHistoryTimeline\TempleHistoryTimelineViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class TempleHistoryTimelineController extends Controller
{
    protected CreateTempleHistoryTimelineUseCase $createUseCase;

    protected GetAllTempleHistoryTimelineUseCase $getAllUseCase;

    protected GetTempleHistoryTimelineDetailUseCase $getDetailUseCase;

    protected UpdateTempleHistoryTimelineUseCase $updateUseCase;

    protected DeleteTempleHistoryTimelineUseCase $deleteUseCase;

    public function __construct(
        CreateTempleHistoryTimelineUseCase $createUseCase,
        GetAllTempleHistoryTimelineUseCase $getAllUseCase,
        GetTempleHistoryTimelineDetailUseCase $getDetailUseCase,
        UpdateTempleHistoryTimelineUseCase $updateUseCase,
        DeleteTempleHistoryTimelineUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TempleHistoryTimelineViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = TempleHistoryTimelineViewModel::fromEntity($entity);

        return view('pages.admin.temple-history-timeline.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleHistoryTimelineRequest $request, string $code): RedirectResponse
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
