<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\ContentSetting;

use App\Modules\Admin\Application\UseCases\ContentSetting\CreateContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\DeleteContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\GetAllContentSettingUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\GetContentSettingDetailUseCase;
use App\Modules\Admin\Application\UseCases\ContentSetting\UpdateContentSettingUseCase;
use App\Modules\Admin\Presentation\Http\Requests\ContentSetting\ContentSettingRequest;
use App\Modules\Admin\Presentation\ViewModels\ContentSetting\ContentSettingViewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class ContentSettingController extends Controller
{
    protected CreateContentSettingUseCase $createUseCase;

    protected GetAllContentSettingUseCase $getAllUseCase;

    protected GetContentSettingDetailUseCase $getDetailUseCase;

    protected UpdateContentSettingUseCase $updateUseCase;

    protected DeleteContentSettingUseCase $deleteUseCase;

    public function __construct(
        CreateContentSettingUseCase $createUseCase,
        GetAllContentSettingUseCase $getAllUseCase,
        GetContentSettingDetailUseCase $getDetailUseCase,
        UpdateContentSettingUseCase $updateUseCase,
        DeleteContentSettingUseCase $deleteUseCase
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
        $viewModels = array_map(fn ($e) => ContentSettingViewModel::fromEntity($e), $entities);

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

    public function show(int $id)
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
