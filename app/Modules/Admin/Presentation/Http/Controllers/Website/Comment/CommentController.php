<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Comment;

use App\Modules\Admin\Application\UseCases\Comment\CreateCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\DeleteCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\GetAllCommentUseCase;
use App\Modules\Admin\Application\UseCases\Comment\GetCommentDetailUseCase;
use App\Modules\Admin\Application\UseCases\Comment\UpdateCommentUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Comment\CommentRequest;
use App\Modules\Admin\Presentation\ViewModels\Comment\CommentViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    protected CreateCommentUseCase $createUseCase;

    protected GetAllCommentUseCase $getAllUseCase;

    protected GetCommentDetailUseCase $getDetailUseCase;

    protected UpdateCommentUseCase $updateUseCase;

    protected DeleteCommentUseCase $deleteUseCase;

    public function __construct(
        CreateCommentUseCase $createUseCase,
        GetAllCommentUseCase $getAllUseCase,
        GetCommentDetailUseCase $getDetailUseCase,
        UpdateCommentUseCase $updateUseCase,
        DeleteCommentUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => CommentViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = CommentViewModel::fromEntity($entity);

        return view('pages.admin.comment.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(CommentRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();
        $this->updateUseCase->execute($code, $data);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }

    public function destroy(string $code): RedirectResponse
    {
        $this->deleteUseCase->execute($code);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Xóa thành công!',
        ]);
    }
}
