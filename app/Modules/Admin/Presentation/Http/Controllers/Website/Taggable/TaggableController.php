<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Taggable;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Taggable\CreateTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\DeleteTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\GetAllTaggableUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\GetTaggableDetailUseCase;
use App\Modules\Admin\Application\UseCases\Taggable\UpdateTaggableUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Taggable\TaggableRequest;
use App\Modules\Admin\Presentation\ViewModels\Taggable\TaggableViewModel;
use Illuminate\Http\RedirectResponse;

class TaggableController extends Controller
{
    protected CreateTaggableUseCase $createUseCase;

    protected GetAllTaggableUseCase $getAllUseCase;

    protected GetTaggableDetailUseCase $getDetailUseCase;

    protected UpdateTaggableUseCase $updateUseCase;

    protected DeleteTaggableUseCase $deleteUseCase;

    public function __construct(
        CreateTaggableUseCase $createUseCase,
        GetAllTaggableUseCase $getAllUseCase,
        GetTaggableDetailUseCase $getDetailUseCase,
        UpdateTaggableUseCase $updateUseCase,
        DeleteTaggableUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TaggableViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
