<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleHero;

use App\Models\TempleHero;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Foundation\Http\FormRequest;

class TempleHeroMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'hero-banner',
        'name' => 'Hero Banner',
        'path' => 'temple-heroes',
        'description' => 'Thư mục chứa media của Hero Banner',
    ];

    protected function modelClass(): string
    {
        return TempleHero::class;
    }

    protected function uploadContext(): string
    {
        return 'temple-heroes';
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
    public function prepareHeroStorePayload(FormRequest $request): array
    {
        $data = $request->validated();

        if ($request->hasFile('background_image')) {
            $stored = $this->uploadService->store(
                $request->file('background_image'),
                'image',
                $this->uploadContext(),
                ImageUploadProcessor::PRESET_BANNER,
            );
            $data['background_image'] = self::STORAGE_PREFIX.$stored['path'];
        } elseif (! isset($data['background_image']) || ! is_string($data['background_image']) || trim($data['background_image']) === '') {
            unset($data['background_image']);
        }

        unset($data['remove_background_image']);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    public function prepareHeroUpdatePayload(FormRequest $request, ?string $existingBackgroundImage): array
    {
        $data = $request->validated();
        $shouldRemove = (bool) ($data['remove_background_image'] ?? false);

        if ($request->hasFile('background_image')) {
            $newPath = $this->resolveUploadedField(
                $request,
                $data,
                'background_image',
                'remove_background_image',
                $existingBackgroundImage,
            );
            $data['background_image'] = $this->resolveMediaField($existingBackgroundImage, $newPath, false);
        } elseif ($shouldRemove) {
            $data['background_image'] = $this->resolveMediaField($existingBackgroundImage, null, true);
        } elseif (isset($data['background_image']) && is_string($data['background_image']) && trim($data['background_image']) !== '') {
            $data['background_image'] = $this->resolveMediaField(
                $existingBackgroundImage,
                trim($data['background_image']),
                false,
            );
        } else {
            $data['background_image'] = $existingBackgroundImage;
        }

        unset($data['remove_background_image']);

        return $data;
    }

    public function dispatchHeroMediaSync(int $modelId, ?string $backgroundImage, ?int $actorId, ?string $title): void
    {
        $this->mediaSyncService->dispatchSync(
            modelType: $this->modelClass(),
            modelId: $modelId,
            collections: [
                'banner' => $backgroundImage ? [$backgroundImage] : [],
            ],
            folderConfig: $this->folderConfig(),
            actorId: $actorId,
            labelPrefix: $title,
        );
    }

    public function cleanupBackgroundImage(?string $backgroundImage): void
    {
        $this->deletePublicStorageFile($backgroundImage);
    }
}
