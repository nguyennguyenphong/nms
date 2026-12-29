<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleInfo;

use App\Models\TempleInfo as TempleInfoModel;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Foundation\Http\FormRequest;

class TempleInfoMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'thong-tin-tu-vien',
        'name' => 'Thông tin tự viện',
        'path' => 'temple-info',
        'description' => 'Thư mục chứa logo và media của thông tin tự viện',
    ];

    protected function modelClass(): string
    {
        return TempleInfoModel::class;
    }

    protected function uploadContext(): string
    {
        return 'temple-info';
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    protected function folderConfig(): array
    {
        return self::MEDIA_FOLDER_CONFIG;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(FormRequest $request): array
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $stored = $this->uploadService->store($request->file('logo'), 'image', $this->uploadContext(), ImageUploadProcessor::PRESET_AVATAR);
            $data['logo'] = self::STORAGE_PREFIX.$stored['path'];
        } elseif (! isset($data['logo']) || ! is_string($data['logo']) || str_starts_with($data['logo'], '{')) {
            unset($data['logo']);
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdateLogoPayload(FormRequest $request, ?string $existingLogo): array
    {
        $data = $request->validated();
        $removeLogo = (bool) ($data['remove_logo'] ?? $data['logo_removed'] ?? false);
        $data['remove_logo'] = $removeLogo;

        $data['logo'] = $this->resolveUploadedField(
            $request,
            [...$data, 'remove_logo' => $removeLogo],
            'logo',
            'remove_logo',
            $existingLogo,
        );

        return $data;
    }

    public function dispatchLogoSync(
        int $modelId,
        ?string $logo,
        ?string $history,
        ?int $actorId,
        ?string $name,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: $this->modelClass(),
            modelId: $modelId,
            collections: [
                'logo' => $logo ? [$logo] : [],
                'content_media' => $this->htmlMediaExtractor->extractPublicPaths($history),
            ],
            folderConfig: $this->folderConfig(),
            actorId: $actorId,
            labelPrefix: $name,
        );
    }
}
