<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Bookmark;

use App\Modules\Admin\Application\UseCases\Bookmark\CreateBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\DeleteBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\GetAllBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\GetBookmarkDetailUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\UpdateBookmarkUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Bookmark\BookmarkRequest;
use App\Modules\Admin\Presentation\ViewModels\Bookmark\BookmarkViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Bookmarks.
 */
class BookmarkController extends Controller
{
    public function __construct(
        protected readonly CreateBookmarkUseCase $createUseCase,
        protected readonly GetAllBookmarkUseCase $getAllUseCase,
        protected readonly GetBookmarkDetailUseCase $getDetailUseCase,
        protected readonly UpdateBookmarkUseCase $updateUseCase,
        protected readonly DeleteBookmarkUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => BookmarkViewModel::fromEntity($entity), $entities);

        return view('pages.admin.bookmark.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(BookmarkRequest $request): RedirectResponse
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
        $viewModel = BookmarkViewModel::fromEntity($entity);

        return view('pages.admin.bookmark.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(BookmarkRequest $request, int $id): RedirectResponse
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
