<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\MemorialTablet;

use App\Modules\Admin\Application\UseCases\MemorialTablet\CreateMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\DeleteMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\GetAllMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\GetMemorialTabletDetailUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\UpdateMemorialTabletUseCase;
use App\Modules\Admin\Presentation\Http\Requests\MemorialTablet\MemorialTabletRequest;
use App\Modules\Admin\Presentation\ViewModels\MemorialTablet\MemorialTabletViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Memorial Tablets.
 */
class MemorialTabletController extends Controller
{
    public function __construct(
        protected readonly CreateMemorialTabletUseCase $createUseCase,
        protected readonly GetAllMemorialTabletUseCase $getAllUseCase,
        protected readonly GetMemorialTabletDetailUseCase $getDetailUseCase,
        protected readonly UpdateMemorialTabletUseCase $updateUseCase,
        protected readonly DeleteMemorialTabletUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => MemorialTabletViewModel::fromEntity($entity), $entities);

        return view('pages.admin.memorial-tablet.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(MemorialTabletRequest $request): RedirectResponse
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
        $viewModel = MemorialTabletViewModel::fromEntity($entity);

        return view('pages.admin.memorial-tablet.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(MemorialTabletRequest $request, int $id): RedirectResponse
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
