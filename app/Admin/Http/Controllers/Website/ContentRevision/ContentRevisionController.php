<?php

namespace App\Admin\Http\Controllers\Website\ContentRevision;

use App\Admin\Application\UseCases\ContentRevision\CreateContentRevisionUseCase;
use App\Admin\Application\UseCases\ContentRevision\DeleteContentRevisionUseCase;
use App\Admin\Application\UseCases\ContentRevision\GetAllContentRevisionUseCase;
use App\Admin\Application\UseCases\ContentRevision\GetContentRevisionDetailUseCase;
use App\Admin\Application\UseCases\ContentRevision\UpdateContentRevisionUseCase;
use App\Admin\Http\Requests\ContentRevision\ContentRevisionRequest;
use App\Admin\Presentation\ViewModels\ContentRevision\ContentRevisionViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ContentRevisionController extends Controller
{
    protected CreateContentRevisionUseCase $createUseCase;

    protected GetAllContentRevisionUseCase $getAllUseCase;

    protected GetContentRevisionDetailUseCase $getDetailUseCase;

    protected UpdateContentRevisionUseCase $updateUseCase;

    protected DeleteContentRevisionUseCase $deleteUseCase;

    public function __construct(
        CreateContentRevisionUseCase $createUseCase,
        GetAllContentRevisionUseCase $getAllUseCase,
        GetContentRevisionDetailUseCase $getDetailUseCase,
        UpdateContentRevisionUseCase $updateUseCase,
        DeleteContentRevisionUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => ContentRevisionViewModel::fromEntity($e), $entities);

        return view('pages.admin.content-revision.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(ContentRevisionRequest $request): RedirectResponse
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
        $viewModel = ContentRevisionViewModel::fromEntity($entity);

        return view('pages.admin.content-revision.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ContentRevisionRequest $request, int $id): RedirectResponse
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
