<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PrayerRequest;

use App\Modules\Admin\Application\UseCases\PrayerRequest\CreatePrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\DeletePrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\GetAllPrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\GetPrayerRequestDetailUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\UpdatePrayerRequestUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PrayerRequest\PrayerRequestRequest;
use App\Modules\Admin\Presentation\ViewModels\PrayerRequest\PrayerRequestViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrayerRequestController extends Controller
{
    public function __construct(
        protected readonly CreatePrayerRequestUseCase $createUseCase,
        protected readonly GetAllPrayerRequestUseCase $getAllUseCase,
        protected readonly GetPrayerRequestDetailUseCase $getDetailUseCase,
        protected readonly UpdatePrayerRequestUseCase $updateUseCase,
        protected readonly DeletePrayerRequestUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PrayerRequestViewModel::fromEntity($entity), $entities);

        return view('pages.admin.prayer-request.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PrayerRequestRequest $request): RedirectResponse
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
        $viewModel = PrayerRequestViewModel::fromEntity($entity);

        return view('pages.admin.prayer-request.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PrayerRequestRequest $request, int $id): RedirectResponse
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
