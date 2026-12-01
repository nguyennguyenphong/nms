<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ModelHasMedia;

use App\Modules\Admin\Application\UseCases\ModelHasMedia\CreateModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\DeleteModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\GetAllModelHasMediaUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\GetModelHasMediaDetailUseCase;
use App\Modules\Admin\Application\UseCases\ModelHasMedia\UpdateModelHasMediaUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ModelHasMedia\ModelHasMediaRequest;
use App\Modules\Admin\Presentation\ViewModels\ModelHasMedia\ModelHasMediaViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ModelHasMediaController extends Controller
{
    protected CreateModelHasMediaUseCase $createUseCase;

    protected GetAllModelHasMediaUseCase $getAllUseCase;

    protected GetModelHasMediaDetailUseCase $getDetailUseCase;

    protected UpdateModelHasMediaUseCase $updateUseCase;

    protected DeleteModelHasMediaUseCase $deleteUseCase;

    public function __construct(
        CreateModelHasMediaUseCase $createUseCase,
        GetAllModelHasMediaUseCase $getAllUseCase,
        GetModelHasMediaDetailUseCase $getDetailUseCase,
        UpdateModelHasMediaUseCase $updateUseCase,
        DeleteModelHasMediaUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => ModelHasMediaViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
