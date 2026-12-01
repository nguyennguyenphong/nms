<?php

namespace App\Admin\Http\Controllers\Website\PrayerRequest;

use App\Admin\Application\UseCases\PrayerRequest\CreatePrayerRequestUseCase;
use App\Admin\Application\UseCases\PrayerRequest\DeletePrayerRequestUseCase;
use App\Admin\Application\UseCases\PrayerRequest\GetAllPrayerRequestUseCase;
use App\Admin\Application\UseCases\PrayerRequest\GetPrayerRequestDetailUseCase;
use App\Admin\Application\UseCases\PrayerRequest\UpdatePrayerRequestUseCase;
use App\Admin\Http\Requests\PrayerRequest\PrayerRequestRequest;
use App\Admin\Presentation\ViewModels\PrayerRequest\PrayerRequestViewModel;
use App\Http\Controllers\Controller;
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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = PrayerRequestViewModel::fromEntity($entity);

        return view('pages.admin.prayer-request.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PrayerRequestRequest $request, string $code): RedirectResponse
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
