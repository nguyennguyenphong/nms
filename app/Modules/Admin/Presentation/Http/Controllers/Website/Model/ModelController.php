<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Model;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Model\CreateModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\DeleteModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\GetAllModelUseCase;
use App\Modules\Admin\Application\UseCases\Model\GetModelDetailUseCase;
use App\Modules\Admin\Application\UseCases\Model\UpdateModelUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Model\ModelRequest;
use App\Modules\Admin\Presentation\ViewModels\Model\ModelViewModel;
use Illuminate\Http\RedirectResponse;

class ModelController extends Controller
{
    protected CreateModelUseCase $createUseCase;

    protected GetAllModelUseCase $getAllUseCase;

    protected GetModelDetailUseCase $getDetailUseCase;

    protected UpdateModelUseCase $updateUseCase;

    protected DeleteModelUseCase $deleteUseCase;

    public function __construct(
        CreateModelUseCase $createUseCase,
        GetAllModelUseCase $getAllUseCase,
        GetModelDetailUseCase $getDetailUseCase,
        UpdateModelUseCase $updateUseCase,
        DeleteModelUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => ModelViewModel::fromEntity($e), $entities);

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

    public function show(string $code)
    {
        $entity = $this->getDetailUseCase->execute($code);
        $viewModel = ModelViewModel::fromEntity($entity);

        return view('pages.admin.model.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ModelRequest $request, string $code): RedirectResponse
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
