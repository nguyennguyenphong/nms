<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHero;

use App\Modules\Admin\Application\UseCases\TempleHero\CreateTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\DeleteTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\GetAllTempleHeroUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\GetTempleHeroDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleHero\UpdateTempleHeroUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleHero\TempleHeroRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleHero\TempleHeroViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleHeroController extends Controller
{
    public function __construct(
        protected readonly CreateTempleHeroUseCase $createUseCase,
        protected readonly GetAllTempleHeroUseCase $getAllUseCase,
        protected readonly GetTempleHeroDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleHeroUseCase $updateUseCase,
        protected readonly DeleteTempleHeroUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TempleHeroViewModel::fromEntity($entity), $entities);

        return view('pages.admin.temple-hero.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleHeroRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('background_image')) {
            $stored = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class)->store(
                $request->file('background_image'),
                'image',
                'temple-heroes',
                \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_BANNER,
            );
            $data['background_image'] = $stored['path'];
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
        $viewModel = TempleHeroViewModel::fromEntity($entity);

        return view('pages.admin.temple-hero.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleHeroRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('background_image')) {
            $stored = app(\App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService::class)->store(
                $request->file('background_image'),
                'image',
                'temple-heroes',
                \App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor::PRESET_BANNER,
            );
            $data['background_image'] = $stored['path'];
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
