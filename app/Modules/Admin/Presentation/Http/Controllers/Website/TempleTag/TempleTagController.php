<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTag;

use App\Modules\Admin\Application\UseCases\TempleTag\CreateTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\DeleteTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\GetAllTempleTagUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\GetTempleTagDetailUseCase;
use App\Modules\Admin\Application\UseCases\TempleTag\UpdateTempleTagUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleTag\TempleTagRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleTag\TempleTagViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class TempleTagController extends Controller
{
    protected CreateTempleTagUseCase $createUseCase;

    protected GetAllTempleTagUseCase $getAllUseCase;

    protected GetTempleTagDetailUseCase $getDetailUseCase;

    protected UpdateTempleTagUseCase $updateUseCase;

    protected DeleteTempleTagUseCase $deleteUseCase;

    public function __construct(
        CreateTempleTagUseCase $createUseCase,
        GetAllTempleTagUseCase $getAllUseCase,
        GetTempleTagDetailUseCase $getDetailUseCase,
        UpdateTempleTagUseCase $updateUseCase,
        DeleteTempleTagUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => TempleTagViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = TempleTagViewModel::fromEntity($entity);

        return view('pages.admin.temple-tag.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(TempleTagRequest $request, string $code): RedirectResponse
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
