<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Bookmark;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Bookmark\CreateBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\DeleteBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\GetAllBookmarkUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\GetBookmarkDetailUseCase;
use App\Modules\Admin\Application\UseCases\Bookmark\UpdateBookmarkUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Bookmark\BookmarkRequest;
use App\Modules\Admin\Presentation\ViewModels\Bookmark\BookmarkViewModel;
use Illuminate\Http\RedirectResponse;

class BookmarkController extends Controller
{
    protected CreateBookmarkUseCase $createUseCase;

    protected GetAllBookmarkUseCase $getAllUseCase;

    protected GetBookmarkDetailUseCase $getDetailUseCase;

    protected UpdateBookmarkUseCase $updateUseCase;

    protected DeleteBookmarkUseCase $deleteUseCase;

    public function __construct(
        CreateBookmarkUseCase $createUseCase,
        GetAllBookmarkUseCase $getAllUseCase,
        GetBookmarkDetailUseCase $getDetailUseCase,
        UpdateBookmarkUseCase $updateUseCase,
        DeleteBookmarkUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => BookmarkViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
