<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Faq;

use App\Modules\Admin\Application\UseCases\Faq\CreateFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\DeleteFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\GetAllFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\GetFaqDetailUseCase;
use App\Modules\Admin\Application\UseCases\Faq\UpdateFaqUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Faq\FaqRequest;
use App\Modules\Admin\Presentation\ViewModels\Faq\FaqViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class FaqController extends Controller
{
    protected CreateFaqUseCase $createUseCase;

    protected GetAllFaqUseCase $getAllUseCase;

    protected GetFaqDetailUseCase $getDetailUseCase;

    protected UpdateFaqUseCase $updateUseCase;

    protected DeleteFaqUseCase $deleteUseCase;

    public function __construct(
        CreateFaqUseCase $createUseCase,
        GetAllFaqUseCase $getAllUseCase,
        GetFaqDetailUseCase $getDetailUseCase,
        UpdateFaqUseCase $updateUseCase,
        DeleteFaqUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => FaqViewModel::fromEntity($e), $entities);

        return view('pages.admin.faq.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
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
        $viewModel = FaqViewModel::fromEntity($entity);

        return view('pages.admin.faq.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(FaqRequest $request, string $code): RedirectResponse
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
