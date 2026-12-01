<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Page;

use App\Modules\Admin\Application\UseCases\Page\CreatePageUseCase;
use App\Modules\Admin\Application\UseCases\Page\DeletePageUseCase;
use App\Modules\Admin\Application\UseCases\Page\GetAllPageUseCase;
use App\Modules\Admin\Application\UseCases\Page\GetPageDetailUseCase;
use App\Modules\Admin\Application\UseCases\Page\UpdatePageUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Page\PageRequest;
use App\Modules\Admin\Presentation\ViewModels\Page\PageViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    protected CreatePageUseCase $createUseCase;

    protected GetAllPageUseCase $getAllUseCase;

    protected GetPageDetailUseCase $getDetailUseCase;

    protected UpdatePageUseCase $updateUseCase;

    protected DeletePageUseCase $deleteUseCase;

    public function __construct(
        CreatePageUseCase $createUseCase,
        GetAllPageUseCase $getAllUseCase,
        GetPageDetailUseCase $getDetailUseCase,
        UpdatePageUseCase $updateUseCase,
        DeletePageUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => PageViewModel::fromEntity($e), $entities);

        return view('pages.admin.page.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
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
        $viewModel = PageViewModel::fromEntity($entity);

        return view('pages.admin.page.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(PageRequest $request, string $code): RedirectResponse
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
