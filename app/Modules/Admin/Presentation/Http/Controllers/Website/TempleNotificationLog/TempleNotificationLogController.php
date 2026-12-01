<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationLog;

use App\Modules\Admin\Application\UseCases\TempleNotificationLog\CreateTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\DeleteTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\GetAllTempleNotificationLogUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\GetTempleNotificationLogDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleNotificationLog\UpdateTempleNotificationLogUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleNotificationLog\TempleNotificationLogRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleNotificationLog\TempleNotificationLogViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class TempleNotificationLogController extends Controller
{
    protected CreateTempleNotificationLogUseCase $createUseCase;

    protected GetAllTempleNotificationLogUseCase $getAllUseCase;

    protected GetTempleNotificationLogDetailUseCase $getDetailUseCase;

    protected UpdateTempleNotificationLogUseCase $updateUseCase;

    protected DeleteTempleNotificationLogUseCase $deleteUseCase;

    public function __construct(
        CreateTempleNotificationLogUseCase $createUseCase,
        GetAllTempleNotificationLogUseCase $getAllUseCase,
        GetTempleNotificationLogDetailUseCase $getDetailUseCase,
        UpdateTempleNotificationLogUseCase $updateUseCase,
        DeleteTempleNotificationLogUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TempleNotificationLogViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = TempleNotificationLogViewModel::fromEntity($entity);

        return view('pages.admin.temple-notification-log.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleNotificationLogRequest $request, string $code): RedirectResponse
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
