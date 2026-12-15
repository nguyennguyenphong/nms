<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\TempleInfo;

use App\Modules\Admin\Application\UseCases\TempleInfo\CreateTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\GetTempleInfoUseCase;
use App\Modules\Admin\Application\UseCases\TempleInfo\UpdateTempleInfoUseCase;
use App\Modules\Admin\Presentation\Http\Requests\TempleInfo\TempleInfoRequest;
use App\Modules\Admin\Presentation\ViewModels\TempleInfo\TempleInfoViewModel;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class TempleInfoController extends Controller
{
    private const STORAGE_PREFIX = 'storage/';

    private const MEDIA_DIRECTORY = 'temple-info';

    public function __construct(
        private readonly CreateTempleInfoUseCase $createTempleInfoUseCase,
        private readonly GetTempleInfoUseCase $getTempleInfoUseCase,
        private readonly UpdateTempleInfoUseCase $updateTempleInfoUseCase,
    ) {}

    /**
     * Return directly to a single form. If data is present, display it for updating; if not, display an empty form for creation.
     */
    public function index(): Response
    {
        $entity = $this->getTempleInfoUseCase->execute();
        $templeInfo = $entity ? TempleInfoViewModel::fromEntity($entity) : null;

        return Inertia::render('admin/temple-info/index', [
            'item' => $templeInfo?->toArray(),
            'urls' => [
                'index' => route('admin.temple-info.index'),
                'store' => route('admin.temple-info.store'),
                'update' => $templeInfo
                    ? route('admin.temple-info.update', ['id' => $templeInfo->id])
                    : null,
            ],
        ]);
    }

    /**
     * Handling new creation when there is no system data (the first time you click submit).
     */
    public function store(TempleInfoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = self::STORAGE_PREFIX.MediaStorage::store($request->file('logo'), self::MEDIA_DIRECTORY);
        }

        $this->createTempleInfoUseCase->execute($data);

        return redirect()
            ->route('admin.temple-info.index')
            ->with([
                'type' => 'success',
                'message' => trans('admin.messages.created'),
            ]);
    }

    /**
     * Handling updates (Subsequent submit clicks - Use PUT).
     */
    public function update(TempleInfoRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $existing = $this->getTempleInfoUseCase->execute();
        $oldLogo = $existing?->getLogo();

        $data['logo'] = $this->resolveLogoForUpdate($request, $oldLogo);
        $result = $this->updateTempleInfoUseCase->execute($id, $data);

        return redirect()
            ->route('admin.temple-info.index')
            ->with([
                'type' => $result->isDirty ? 'success' : 'info',
                'message' => $result->isDirty
                    ? trans('admin.messages.updated')
                    : trans('admin.messages.noChanges'),
            ]);
    }

    private function resolveLogoForUpdate(TempleInfoRequest $request, ?string $oldLogo): string
    {
        $resolvedLogo = $oldLogo ?? '';

        if ($request->boolean('logo_removed')) {
            $resolvedLogo = '';
        } elseif ($request->hasFile('logo')) {
            $uploadedLogo = $request->file('logo');
            $isSameLogo = $uploadedLogo instanceof UploadedFile
                && $this->isSameLogoFile($uploadedLogo, $oldLogo);

            if (! $isSameLogo) {
                $resolvedLogo = self::STORAGE_PREFIX.MediaStorage::store($uploadedLogo, self::MEDIA_DIRECTORY);
            }
        }

        return $resolvedLogo;
    }

    /**
     * Check if the uploaded logo file is the same as the existing one.
     */
    private function isSameLogoFile(UploadedFile $uploadedLogo, ?string $oldLogo): bool
    {
        if (! $oldLogo) {
            return false;
        }

        $cleanPath = ltrim(str_replace(self::STORAGE_PREFIX, '', $oldLogo), '/');
        $disk = Storage::disk('public');

        if (! $disk->exists($cleanPath)) {
            return false;
        }

        $existingLogoPath = $disk->path($cleanPath);
        $uploadedHash = md5_file($uploadedLogo->getRealPath());
        $existingHash = md5_file($existingLogoPath);

        return $uploadedHash !== false
            && $existingHash !== false
            && hash_equals($existingHash, $uploadedHash);
    }
}
