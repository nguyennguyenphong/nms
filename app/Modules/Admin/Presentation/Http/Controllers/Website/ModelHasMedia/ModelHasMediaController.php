<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ModelHasMedia;

use App\Modules\Admin\Application\UseCases\ModelHasMedia\CreateModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\DeleteModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\GetAllModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\GetModelHasMediaDetailUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\UpdateModelHasMediaUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ModelHasMedia\ModelHasMediaRequest;
use App\Modules\Admin\Presentation\ViewModels\ModelHasMedia\ModelHasMediaViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Model Has Media relationships.
 */
class ModelHasMediaController extends Controller
{
    public function __construct(
        protected readonly CreateModelHasMediaUseCase $createUseCase,
        protected readonly GetAllModelHasMediaUseCase $getAllUseCase,
        protected readonly GetModelHasMediaDetailUseCase $getDetailUseCase,
        protected readonly UpdateModelHasMediaUseCase $updateUseCase,
        protected readonly DeleteModelHasMediaUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => ModelHasMediaViewModel::fromEntity($entity), $entities);

        return view('pages.admin.model-has-media.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(ModelHasMediaRequest $request): RedirectResponse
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
        $viewModel = ModelHasMediaViewModel::fromEntity($entity);

        return view('pages.admin.model-has-media.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ModelHasMediaRequest $request, int $id): RedirectResponse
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
