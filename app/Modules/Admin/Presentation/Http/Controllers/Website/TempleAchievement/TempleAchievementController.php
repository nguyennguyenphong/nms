<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievement;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleAchievement\CreateTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\DeleteTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\GetAllTempleAchievementUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\GetTempleAchievementDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleAchievement\UpdateTempleAchievementUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleAchievement\TempleAchievementRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleAchievement\TempleAchievementViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleAchievementController extends Controller
{
    public function __construct(
        protected readonly CreateTempleAchievementUseCase $createUseCase,
        protected readonly GetAllTempleAchievementUseCase $getAllUseCase,
        protected readonly GetTempleAchievementDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleAchievementUseCase $updateUseCase,
        protected readonly DeleteTempleAchievementUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TempleAchievementViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = TempleAchievementViewModel::fromEntity($entity);

        return view('pages.admin.temple-achievement.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleAchievementRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('achievement_image')) {
            $data['achievement_image'] = MediaStorage::store($request->file('achievement_image'), 'uploads');
        }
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
