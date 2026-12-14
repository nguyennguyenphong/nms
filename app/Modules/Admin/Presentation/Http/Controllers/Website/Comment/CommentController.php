<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Comment;

use App\Modules\Admin\Application\UseCases\Comment\CreateCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\DeleteCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\GetAllCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\GetCommentDetailUseCase;
use App\Modules\Admin\Application\UseCases\Comment\UpdateCommentUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Comment\CommentRequest;
use App\Modules\Admin\Presentation\ViewModels\Comment\CommentViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Comments.
 */
class CommentController extends Controller
{
    public function __construct(
        protected readonly CreateCommentUseCase $createUseCase,
        protected readonly GetAllCommentUseCase $getAllUseCase,
        protected readonly GetCommentDetailUseCase $getDetailUseCase,
        protected readonly UpdateCommentUseCase $updateUseCase,
        protected readonly DeleteCommentUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => CommentViewModel::fromEntity($entity), $entities);

        return view('pages.admin.comment.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(CommentRequest $request): RedirectResponse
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
        $viewModel = CommentViewModel::fromEntity($entity);

        return view('pages.admin.comment.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(CommentRequest $request, int $id): RedirectResponse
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
