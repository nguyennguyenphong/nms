<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleAchievement;

use App\Models\TempleAchievement;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TempleAchievementMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'thanh-tuu-tu-vien',
        'name' => 'Thành tựu tự viện',
        'path' => 'temple-achievements',
        'description' => 'Thư mục chứa hình ảnh thành tựu tự viện',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function prepareStorePayload(FormRequest $request): array
    {
        $data = $request->validated();
        unset($data['remove_image']);

        if ($request->hasFile('achievement_image')) {
            $stored = $this->uploadService->store($request->file('achievement_image'), 'image', 'temple-achievements', ImageUploadProcessor::PRESET_ARTICLE);
            $data['achievement_image'] = self::STORAGE_PREFIX.$stored['path'];
        } elseif (! isset($data['achievement_image']) || ! is_string($data['achievement_image'])) {
            $data['achievement_image'] = null;
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareUpdatePayload(FormRequest $request, ?string $existingImage): array
    {
        $data = $request->validated();
        $resolved = $existingImage;

        if ($request->hasFile('achievement_image')) {
            $uploaded = $request->file('achievement_image');
            if ($uploaded instanceof UploadedFile) {
                $stored = $this->uploadService->store($uploaded, 'image', 'temple-achievements', ImageUploadProcessor::PRESET_ARTICLE);
                $resolved = self::STORAGE_PREFIX.$stored['path'];
            }
        } elseif ($data['remove_image'] ?? false) {
            $resolved = null;
        }

        if ($resolved !== $existingImage) {
            $this->deletePublicStorageFile($existingImage);
        }

        $data['achievement_image'] = $resolved;
        unset($data['remove_image']);

        return $data;
    }

    public function dispatchSync(TempleAchievement $record, ?int $actorId): void
    {
        $this->mediaSyncService->dispatchSync(
            modelType: TempleAchievement::class,
            modelId: (int) $record->id,
            collections: [
                'achievement_image' => $record->achievement_image ? [$record->achievement_image] : [],
            ],
            folderConfig: self::MEDIA_FOLDER_CONFIG,
            actorId: $actorId,
            labelPrefix: $record->achievement_name,
        );
    }

    public function deletePublicStorageFile(?string $publicPath): void
    {
        if (! $publicPath || ! str_starts_with($publicPath, self::STORAGE_PREFIX)) {
            return;
        }

        $relativePath = substr($publicPath, strlen(self::STORAGE_PREFIX));
        if ($relativePath !== '') {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
