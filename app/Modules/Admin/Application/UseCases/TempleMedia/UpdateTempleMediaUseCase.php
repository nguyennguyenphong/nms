<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;

class UpdateTempleMediaUseCase extends BaseUseCase
{
    public function __construct(protected TempleMediaService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleMediaEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleMediaEntity::update(
            id: $existing->getId(),
            folderId: isset($data['folder_id']) ? (int) $data['folder_id'] : $existing->getFolderId(),
            disk: isset($data['disk']) ? (string) $data['disk'] : $existing->getDisk(),
            path: isset($data['path']) ? (string) $data['path'] : $existing->getPath(),
            url: isset($data['url']) ? (string) $data['url'] : $existing->getUrl(),
            thumbnailUrl: isset($data['thumbnail_url']) ? (string) $data['thumbnail_url'] : $existing->getThumbnailUrl(),
            fileName: isset($data['file_name']) ? (string) $data['file_name'] : $existing->getFileName(),
            originalName: isset($data['original_name']) ? (string) $data['original_name'] : $existing->getOriginalName(),
            mimeType: isset($data['mime_type']) ? (string) $data['mime_type'] : $existing->getMimeType(),
            extension: isset($data['extension']) ? (string) $data['extension'] : $existing->getExtension(),
            size: isset($data['size']) ? (int) $data['size'] : $existing->getSize(),
            width: isset($data['width']) ? (int) $data['width'] : $existing->getWidth(),
            height: isset($data['height']) ? (int) $data['height'] : $existing->getHeight(),
            duration: isset($data['duration']) ? (int) $data['duration'] : $existing->getDuration(),
            altText: isset($data['alt_text']) ? (string) $data['alt_text'] : $existing->getAltText(),
            title: isset($data['title']) ? (string) $data['title'] : $existing->getTitle(),
            caption: isset($data['caption']) ? (string) $data['caption'] : $existing->getCaption(),
            conversions: isset($data['conversions']) ? (array) $data['conversions'] : $existing->getConversions(),
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : $existing->getIsPublic(),
            isOptimized: isset($data['is_optimized']) ? (bool) $data['is_optimized'] : $existing->getIsOptimized(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
