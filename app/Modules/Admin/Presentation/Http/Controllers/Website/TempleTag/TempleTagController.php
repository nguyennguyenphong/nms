<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTag;

use App\Modules\Admin\Application\UseCases\TempleTag\CreateTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\DeleteTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\GetAllTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\GetTempleTagDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\UpdateTempleTagUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleTag\TempleTagRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleTag\TempleTagViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TempleTagController extends Controller
{
    public function __construct(
        protected readonly CreateTempleTagUseCase $createUseCase,
        protected readonly GetAllTempleTagUseCase $getAllUseCase,
        protected readonly GetTempleTagDetailUseCase $getDetailUseCase,
        protected readonly UpdateTempleTagUseCase $updateUseCase,
        protected readonly DeleteTempleTagUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => TempleTagViewModel::fromEntity($entity), $entities);

        return view('pages.admin.temple-tag.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(TempleTagRequest $request): RedirectResponse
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
        $viewModel = TempleTagViewModel::fromEntity($entity);

        return view('pages.admin.temple-tag.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleTagRequest $request, int $id): RedirectResponse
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
