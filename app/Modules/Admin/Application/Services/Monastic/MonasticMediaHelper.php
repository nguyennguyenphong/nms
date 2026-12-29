<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Monastic;

use App\Models\Monastic as MonasticModel;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Foundation\Http\FormRequest;

class MonasticMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'ho-so-tang-ni',
        'name' => 'Hồ sơ Tăng Ni',
        'path' => 'monastics',
        'description' => 'Thư mục chứa ảnh đại diện và media của hồ sơ Tăng Ni',
    ];

    protected function modelClass(): string
    {
        return MonasticModel::class;
    }

    protected function uploadContext(): string
    {
        return 'monastics';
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

        if ($request->hasFile('avatar')) {
            $stored = $this->uploadService->store($request->file('avatar'), 'image', $this->uploadContext(), ImageUploadProcessor::PRESET_AVATAR);
            $data['avatar'] = self::STORAGE_PREFIX.$stored['path'];
        } elseif (! isset($data['avatar']) || ! is_string($data['avatar']) || str_starts_with($data['avatar'], '{')) {
            unset($data['avatar']);
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdateAvatarPayload(FormRequest $request, ?string $existingAvatar): array
    {
        $data = $request->validated();

        $data['avatar'] = $this->resolveUploadedField(
            $request,
            $data,
            'avatar',
            'remove_avatar',
            $existingAvatar,
        );

        return $data;
    }

    public function dispatchAvatarSync(
        int $modelId,
        ?string $avatar,
        ?string $biography,
        ?int $actorId,
        ?string $dharmaName,
    ): void {
        $this->mediaSyncService->dispatchSync(
            modelType: $this->modelClass(),
            modelId: $modelId,
            collections: [
                'avatar' => $avatar ? [$avatar] : [],
                'content_media' => $this->htmlMediaExtractor->extractPublicPaths($biography),
            ],
            folderConfig: $this->folderConfig(),
            actorId: $actorId,
            labelPrefix: $dharmaName,
        );
    }
}
