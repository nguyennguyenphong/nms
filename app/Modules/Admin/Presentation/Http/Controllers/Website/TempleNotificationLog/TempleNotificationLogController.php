<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationLog;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\CreateTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\DeleteTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\GetAllTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\GetTempleNotificationLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\UpdateTempleNotificationLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationLog\TempleNotificationLogRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog\TempleNotificationLogViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleNotificationLogController extends Controller
{
    public function __construct(
        protected readonly CreateTempleNotificationLogUseCase $createUseCase,
        protected readonly GetAllTempleNotificationLogUseCase $getAllUseCase,
        protected readonly GetTempleNotificationLogDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleNotificationLogUseCase $updateUseCase,
        protected readonly DeleteTempleNotificationLogUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TempleNotificationLogViewModel::fromEntity($entity), $entities);

        return view('pages.admin.temple-notification-log.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleNotificationLogRequest $request): RedirectResponse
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
        $viewModel = TempleNotificationLogViewModel::fromEntity($entity);

        return view('pages.admin.temple-notification-log.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleNotificationLogRequest $request, int $id): RedirectResponse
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
