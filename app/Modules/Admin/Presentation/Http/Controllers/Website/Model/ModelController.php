<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Model;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Model\CreateModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\DeleteModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\GetAllModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\GetModelDetailUseCase;
use App\Modules\Admin\Application\UseCases\Model\UpdateModelUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Model\ModelRequest;
use App\Modules\Admin\Presentation\ViewModels\Model\ModelViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Models.
 */
class ModelController extends Controller
{
    public function __construct(
        protected readonly CreateModelUseCase $createUseCase,
        protected readonly GetAllModelUseCase $getAllUseCase,
        protected readonly GetModelDetailUseCase $getDetailUseCase,
        protected readonly UpdateModelUseCase $updateUseCase,
        protected readonly DeleteModelUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => ModelViewModel::fromEntity($entity), $entities);

        return view('pages.admin.model.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(ModelRequest $request): RedirectResponse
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
        $viewModel = ModelViewModel::fromEntity($entity);

        return view('pages.admin.model.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ModelRequest $request, int $id): RedirectResponse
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
