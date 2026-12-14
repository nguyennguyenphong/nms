<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;

class CreateTempleMediaUseCase extends BaseUseCase
{
    public function __construct(protected TempleMediaService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleMediaEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleMediaEntity::create(
            folderId: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            disk: isset($data['disk']) ? (string) $data['disk'] : null,
            path: isset($data['path']) ? (string) $data['path'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            thumbnailUrl: isset($data['thumbnail_url']) ? (string) $data['thumbnail_url'] : null,
            fileName: isset($data['file_name']) ? (string) $data['file_name'] : null,
            originalName: isset($data['original_name']) ? (string) $data['original_name'] : null,
            mimeType: isset($data['mime_type']) ? (string) $data['mime_type'] : null,
            extension: isset($data['extension']) ? (string) $data['extension'] : null,
            size: isset($data['size']) ? (int) $data['size'] : null,
            width: isset($data['width']) ? (int) $data['width'] : null,
            height: isset($data['height']) ? (int) $data['height'] : null,
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
            altText: isset($data['alt_text']) ? (string) $data['alt_text'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            caption: isset($data['caption']) ? (string) $data['caption'] : null,
            conversions: isset($data['conversions']) ? (array) $data['conversions'] : null,
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : null,
            isOptimized: isset($data['is_optimized']) ? (bool) $data['is_optimized'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
