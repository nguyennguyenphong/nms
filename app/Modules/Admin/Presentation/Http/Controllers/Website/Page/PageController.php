<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Page;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Page\CreatePageUseCase;
use App\Modules\Admin\Application\UseCases\Page\DeletePageUseCase;
use App\Modules\Admin\Application\UseCases\Page\GetAllPageUseCase;
use App\Modules\Admin\Application\UseCases\Page\GetPageDetailUseCase;
use App\Modules\Admin\Application\UseCases\Page\UpdatePageUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Page\PageRequest;
use App\Modules\Admin\Presentation\ViewModels\Page\PageViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Pages.
 */
class PageController extends Controller
{
    public function __construct(
        protected readonly CreatePageUseCase $createUseCase,
        protected readonly GetAllPageUseCase $getAllUseCase,
        protected readonly GetPageDetailUseCase $getDetailUseCase,
        protected readonly UpdatePageUseCase $updateUseCase,
        protected readonly DeletePageUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => PageViewModel::fromEntity($entity), $entities);

        return view('pages.admin.page.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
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
        $viewModel = PageViewModel::fromEntity($entity);

        return view('pages.admin.page.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PageRequest $request, int $id): RedirectResponse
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
