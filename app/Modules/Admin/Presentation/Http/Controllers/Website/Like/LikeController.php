<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Like;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Like\CreateLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\DeleteLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\GetAllLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\GetLikeDetailUseCase;
use App\Modules\Admin\Application\UseCases\Like\UpdateLikeUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Like\LikeRequest;
use App\Modules\Admin\Presentation\ViewModels\Like\LikeViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Likes.
 */
class LikeController extends Controller
{
    public function __construct(
        protected readonly CreateLikeUseCase $createUseCase,
        protected readonly GetAllLikeUseCase $getAllUseCase,
        protected readonly GetLikeDetailUseCase $getDetailUseCase,
        protected readonly UpdateLikeUseCase $updateUseCase,
        protected readonly DeleteLikeUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => LikeViewModel::fromEntity($entity), $entities);

        return view('pages.admin.like.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(LikeRequest $request): RedirectResponse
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
        $viewModel = LikeViewModel::fromEntity($entity);

        return view('pages.admin.like.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(LikeRequest $request, int $id): RedirectResponse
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
