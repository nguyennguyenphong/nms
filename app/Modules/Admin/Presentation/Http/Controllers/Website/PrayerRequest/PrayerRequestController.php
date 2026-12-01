<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\PrayerRequest;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\PrayerRequest\CreatePrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\DeletePrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\GetAllPrayerRequestUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\GetPrayerRequestDetailUseCase;
use App\Modules\Admin\Application\UseCases\PrayerRequest\UpdatePrayerRequestUseCase;
use App\Modules\Admin\Presentation\Http\Requests\PrayerRequest\PrayerRequestRequest;
use App\Modules\Admin\Presentation\ViewModels\PrayerRequest\PrayerRequestViewModel;
use Illuminate\Http\RedirectResponse;

class PrayerRequestController extends Controller
{
    protected CreatePrayerRequestUseCase $createUseCase;

    protected GetAllPrayerRequestUseCase $getAllUseCase;

    protected GetPrayerRequestDetailUseCase $getDetailUseCase;

    protected UpdatePrayerRequestUseCase $updateUseCase;

    protected DeletePrayerRequestUseCase $deleteUseCase;

    public function __construct(
        CreatePrayerRequestUseCase $createUseCase,
        GetAllPrayerRequestUseCase $getAllUseCase,
        GetPrayerRequestDetailUseCase $getDetailUseCase,
        UpdatePrayerRequestUseCase $updateUseCase,
        DeletePrayerRequestUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PrayerRequestViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
