<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Like;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Like\CreateLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\DeleteLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\GetAllLikeUseCase;
use App\Modules\Admin\Application\UseCases\Like\GetLikeDetailUseCase;
use App\Modules\Admin\Application\UseCases\Like\UpdateLikeUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Like\LikeRequest;
use App\Modules\Admin\Presentation\ViewModels\Like\LikeViewModel;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    protected CreateLikeUseCase $createUseCase;

    protected GetAllLikeUseCase $getAllUseCase;

    protected GetLikeDetailUseCase $getDetailUseCase;

    protected UpdateLikeUseCase $updateUseCase;

    protected DeleteLikeUseCase $deleteUseCase;

    public function __construct(
        CreateLikeUseCase $createUseCase,
        GetAllLikeUseCase $getAllUseCase,
        GetLikeDetailUseCase $getDetailUseCase,
        UpdateLikeUseCase $updateUseCase,
        DeleteLikeUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => LikeViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
