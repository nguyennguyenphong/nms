<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievement;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleAchievement\CreateTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\DeleteTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\GetAllTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\GetTempleAchievementDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\UpdateTempleAchievementUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleAchievement\TempleAchievementRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleAchievement\TempleAchievementViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;

class TempleAchievementController extends Controller
{
    protected CreateTempleAchievementUseCase $createUseCase;

    protected GetAllTempleAchievementUseCase $getAllUseCase;

    protected GetTempleAchievementDetailUseCase $getDetailUseCase;

    protected UpdateTempleAchievementUseCase $updateUseCase;

    protected DeleteTempleAchievementUseCase $deleteUseCase;

    public function __construct(
        CreateTempleAchievementUseCase $createUseCase,
        GetAllTempleAchievementUseCase $getAllUseCase,
        GetTempleAchievementDetailUseCase $getDetailUseCase,
        UpdateTempleAchievementUseCase $updateUseCase,
        DeleteTempleAchievementUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TempleAchievementViewModel::fromEntity($e), $entities);

        return view('pages.admin.temple-achievement.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleAchievementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('achievement_image')) {
            $data['achievement_image'] = MediaStorage::store($request->file('achievement_image'), 'uploads');
        }
        $this->createUseCase->execute($data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Tạo thành công!',
        ]);
    }

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = TempleAchievementViewModel::fromEntity($entity);

        return view('pages.admin.temple-achievement.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleAchievementRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('achievement_image')) {
            $data['achievement_image'] = MediaStorage::store($request->file('achievement_image'), 'uploads');
        }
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
