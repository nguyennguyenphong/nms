<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHero;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleHero\CreateTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\DeleteTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\GetAllTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\GetTempleHeroDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\UpdateTempleHeroUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleHero\TempleHeroRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleHero\TempleHeroViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;

class TempleHeroController extends Controller
{
    protected CreateTempleHeroUseCase $createUseCase;

    protected GetAllTempleHeroUseCase $getAllUseCase;

    protected GetTempleHeroDetailUseCase $getDetailUseCase;

    protected UpdateTempleHeroUseCase $updateUseCase;

    protected DeleteTempleHeroUseCase $deleteUseCase;

    public function __construct(
        CreateTempleHeroUseCase $createUseCase,
        GetAllTempleHeroUseCase $getAllUseCase,
        GetTempleHeroDetailUseCase $getDetailUseCase,
        UpdateTempleHeroUseCase $updateUseCase,
        DeleteTempleHeroUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TempleHeroViewModel::fromEntity($e), $entities);

        return view('pages.admin.temple-hero.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleHeroRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('background_image')) {
            $data['background_image'] = MediaStorage::store($request->file('background_image'), 'uploads');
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
        $viewModel = TempleHeroViewModel::fromEntity($entity);

        return view('pages.admin.temple-hero.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleHeroRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('background_image')) {
            $data['background_image'] = MediaStorage::store($request->file('background_image'), 'uploads');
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
