<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ContentSetting;

use App\Modules\Admin\Application\UseCases\ContentSetting\CreateContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\DeleteContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\GetAllContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\GetContentSettingDetailUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\UpdateContentSettingUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ContentSetting\ContentSettingRequest;
use App\Modules\Admin\Presentation\ViewModels\ContentSetting\ContentSettingViewModel;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controller for managing Content Settings.
 */
class ContentSettingController extends Controller
{
    public function __construct(
        protected readonly CreateContentSettingUseCase $createUseCase,
        protected readonly GetAllContentSettingUseCase $getAllUseCase,
        protected readonly GetContentSettingDetailUseCase $getDetailUseCase,
        protected readonly UpdateContentSettingUseCase $updateUseCase,
        protected readonly DeleteContentSettingUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        $entities = $this->getAllUseCase->execute();
        $viewModels = array_map(fn ($entity) => ContentSettingViewModel::fromEntity($entity), $entities);

        return view('pages.admin.content-setting.index', [
            'items' => $viewModels,
        ]);
    }

    public function store(ContentSettingRequest $request): RedirectResponse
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
        $viewModel = ContentSettingViewModel::fromEntity($entity);

        return view('pages.admin.content-setting.show', [
            'item' => $viewModel,
        ]);
    }

    public function update(ContentSettingRequest $request, int $id): RedirectResponse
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
