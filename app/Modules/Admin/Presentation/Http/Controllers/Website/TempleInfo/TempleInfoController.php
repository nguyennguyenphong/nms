<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleInfo;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\UseCases\TempleInfo\CreateTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\GetTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\UpdateTempleInfoUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleInfo\TempleInfoRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleInfo\TempleInfoViewModel;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class TempleInfoController extends Controller
{
    public function __construct(
        private readonly CreateTempleInfoUseCase $createTempleInfoUseCase,
        private readonly GetTempleInfoUseCase $getTempleInfoUseCase,
        private readonly UpdateTempleInfoUseCase $updateTempleInfoUseCase,
    ) {}

    /**
     * Return directly to a single form. If data is present, display it for updating; if not, display an empty form for creation.
     */
    public function index()
    {
        $entity = $this->getTempleInfoUseCase->execute();

        // If data is available, map it to the ViewModel; otherwise, return null.
        $templeInfo = $entity ? TempleInfoViewModel::fromEntity($entity) : null;

        return view('pages.admin.temple-info.index', [
            'templeInfo' => $templeInfo,
        ]);
    }

    /**
     * Handling new creation when there is no system data (the first time you click submit)
     */
    public function store(TempleInfoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/'.MediaStorage::store($request->file('logo'), 'temple-info');
        }

        $this->createTempleInfoUseCase->execute($data);

        return redirect()
            ->route('admin.temple-info.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Tạo mới thông tin thành công.',
            ]);
    }

    /**
     * Handling updates (Subsequent submit clicks - Use PUT)
     */
    public function update(TempleInfoRequest $request, string $code): RedirectResponse
    {
        $data = $request->validated();

        $existing = $this->getTempleInfoUseCase->execute();
        $oldLogo = $existing?->getLogo();

        if ($request->input('logo_removed') === '1') {
            $data['logo'] = '';
        } elseif ($request->hasFile('logo')) {
            $uploadedLogo = $request->file('logo');
            $isSameLogo = false;

            if ($oldLogo) {
                $cleanPath = ltrim(str_replace('storage/', '', $oldLogo), '/');
                $disk = Storage::disk('public');

                if ($disk->exists($cleanPath)) {
                    $existingLogoPath = $disk->path($cleanPath);
                    $uploadedHash = md5_file($uploadedLogo->getRealPath());
                    $existingHash = md5_file($existingLogoPath);

                    $isSameLogo = $uploadedHash !== false
                        && $existingHash !== false
                        && hash_equals($existingHash, $uploadedHash);
                }
            }

            $data['logo'] = $isSameLogo
                ? $oldLogo
                : 'storage/'.MediaStorage::store($uploadedLogo, 'temple-info');
        } else {
            $data['logo'] = $oldLogo ?? '';
        }

        $result = $this->updateTempleInfoUseCase->execute($code, $data);

        if (! $result->isDirty) {
            return redirect()
                ->route('admin.temple-info.index')
                ->with('toast', [
                    'type' => 'info',
                    'message' => 'Không có dữ liệu nào thay đổi.',
                ]);
        }

        return redirect()
            ->route('admin.temple-info.index')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Cập nhật thông tin thành công.',
            ]);
    }
}
