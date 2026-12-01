<?php

namespace App\Admin\Http\Controllers\Website\Model;

use App\Admin\Application\UseCases\Model\CreateModelUseCase;
use App\Admin\Application\UseCases\Model\DeleteModelUseCase;
use App\Admin\Application\UseCases\Model\GetAllModelUseCase;
use App\Admin\Application\UseCases\Model\GetModelDetailUseCase;
use App\Admin\Application\UseCases\Model\UpdateModelUseCase;
use App\Admin\Http\Requests\Model\ModelRequest;
use App\Admin\Presentation\ViewModels\Model\ModelViewModel;
use App\Http\Controllers\Controller;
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
