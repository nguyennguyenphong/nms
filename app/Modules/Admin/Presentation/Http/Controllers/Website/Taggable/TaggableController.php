<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Taggable;

use App\Modules\Admin\Application\UseCases\Taggable\CreateTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\DeleteTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\GetAllTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\GetTaggableDetailUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\UpdateTaggableUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Taggable\TaggableRequest;
use App\Modules\Admin\Presentation\ViewModels\Taggable\TaggableViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaggableController extends Controller
{
    public function __construct(
        protected readonly CreateTaggableUseCase $createUseCase,
        protected readonly GetAllTaggableUseCase $getAllUseCase,
        protected readonly GetTaggableDetailUseCase $getDetailUseCase,
        protected readonly UpdateTaggableUseCase $updateUseCase,
        protected readonly DeleteTaggableUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TaggableViewModel::fromEntity($entity), $entities);

        return view('pages.admin.taggable.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TaggableRequest $request): RedirectResponse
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
        $viewModel = TaggableViewModel::fromEntity($entity);

        return view('pages.admin.taggable.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TaggableRequest $request, int $id): RedirectResponse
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
