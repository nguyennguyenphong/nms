<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Faq;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\Faq\CreateFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\DeleteFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\GetAllFaqUseCase;
use App\Modules\Admin\Application\UseCases\Faq\GetFaqDetailUseCase;
use App\Modules\Admin\Application\UseCases\Faq\UpdateFaqUseCase;
use App\Modules\Admin\Presentation\Http\Requests\Faq\FaqRequest;
use App\Modules\Admin\Presentation\ViewModels\Faq\FaqViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing FAQs.
 */
class FaqController extends Controller
{
    public function __construct(
        protected readonly CreateFaqUseCase $createUseCase,
        protected readonly GetAllFaqUseCase $getAllUseCase,
        protected readonly GetFaqDetailUseCase $getDetailUseCase,
        protected readonly UpdateFaqUseCase $updateUseCase,
        protected readonly DeleteFaqUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => FaqViewModel::fromEntity($entity), $entities);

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

    public function show(int $id): View
    {
        $entity = $this->getDetailUseCase->execute($id);
        $viewModel = FaqViewModel::fromEntity($entity);

        return view('pages.admin.faq.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(FaqRequest $request, int $id): RedirectResponse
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
