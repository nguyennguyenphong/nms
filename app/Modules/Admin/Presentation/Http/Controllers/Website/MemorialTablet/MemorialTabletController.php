<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\MemorialTablet;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\MemorialTablet\CreateMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\DeleteMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\GetAllMemorialTabletUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\GetMemorialTabletDetailUseCase;
use App\Modules\Admin\Application\UseCases\MemorialTablet\UpdateMemorialTabletUseCase;
use App\Modules\Admin\Presentation\Http\Requests\MemorialTablet\MemorialTabletRequest;
use App\Modules\Admin\Presentation\ViewModels\MemorialTablet\MemorialTabletViewModel;
use Illuminate\Http\RedirectResponse;

class MemorialTabletController extends Controller
{
    protected CreateMemorialTabletUseCase $createUseCase;

    protected GetAllMemorialTabletUseCase $getAllUseCase;

    protected GetMemorialTabletDetailUseCase $getDetailUseCase;

    protected UpdateMemorialTabletUseCase $updateUseCase;

    protected DeleteMemorialTabletUseCase $deleteUseCase;

    public function __construct(
        CreateMemorialTabletUseCase $createUseCase,
        GetAllMemorialTabletUseCase $getAllUseCase,
        GetMemorialTabletDetailUseCase $getDetailUseCase,
        UpdateMemorialTabletUseCase $updateUseCase,
        DeleteMemorialTabletUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => MemorialTabletViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = MemorialTabletViewModel::fromEntity($entity);

        return view('pages.admin.memorial-tablet.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(MemorialTabletRequest $request, string $code): RedirectResponse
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
