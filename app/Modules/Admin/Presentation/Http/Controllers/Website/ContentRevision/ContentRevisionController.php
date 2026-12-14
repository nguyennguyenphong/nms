<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ContentRevision;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\ContentRevision\CreateContentRevisionUseCase;
use App\Modules\Admin\Application\UseCases\ContentRevision\DeleteContentRevisionUseCase;
use App\Modules\Admin\Application\UseCases\ContentRevision\GetAllContentRevisionUseCase;
use App\Modules\Admin\Application\UseCases\ContentRevision\GetContentRevisionDetailUseCase;
use App\Modules\Admin\Application\UseCases\ContentRevision\UpdateContentRevisionUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ContentRevision\ContentRevisionRequest;
use App\Modules\Admin\Presentation\ViewModels\ContentRevision\ContentRevisionViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Content Revisions.
 */
class ContentRevisionController extends Controller
{
    public function __construct(
        protected readonly CreateContentRevisionUseCase $createUseCase,
        protected readonly GetAllContentRevisionUseCase $getAllUseCase,
        protected readonly GetContentRevisionDetailUseCase $getDetailUseCase,
        protected readonly UpdateContentRevisionUseCase $updateUseCase,
        protected readonly DeleteContentRevisionUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => ContentRevisionViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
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
