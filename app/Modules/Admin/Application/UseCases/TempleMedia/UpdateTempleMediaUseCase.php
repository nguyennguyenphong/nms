<?php

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleMediaUseCase
{
    protected TempleMediaService $service;

    public function __construct(TempleMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleMediaEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleMediaEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            folder_id: isset($data['folder_id']) ? $data['folder_id'] : $existing->getFolderId(),
            disk: isset($data['disk']) ? $data['disk'] : $existing->getDisk(),
            path: isset($data['path']) ? $data['path'] : $existing->getPath(),
            url: isset($data['url']) ? $data['url'] : $existing->getUrl(),
            thumbnail_url: isset($data['thumbnail_url']) ? $data['thumbnail_url'] : $existing->getThumbnailUrl(),
            file_name: isset($data['file_name']) ? $data['file_name'] : $existing->getFileName(),
            original_name: isset($data['original_name']) ? $data['original_name'] : $existing->getOriginalName(),
            mime_type: isset($data['mime_type']) ? $data['mime_type'] : $existing->getMimeType(),
            extension: isset($data['extension']) ? $data['extension'] : $existing->getExtension(),
            size: isset($data['size']) ? $data['size'] : $existing->getSize(),
            width: isset($data['width']) ? $data['width'] : $existing->getWidth(),
            height: isset($data['height']) ? $data['height'] : $existing->getHeight(),
            duration: isset($data['duration']) ? $data['duration'] : $existing->getDuration(),
            alt_text: isset($data['alt_text']) ? $data['alt_text'] : $existing->getAltText(),
            title: isset($data['title']) ? $data['title'] : $existing->getTitle(),
            caption: isset($data['caption']) ? $data['caption'] : $existing->getCaption(),
            conversions: isset($data['conversions']) ? $data['conversions'] : $existing->getConversions(),
            is_public: isset($data['is_public']) ? $data['is_public'] : $existing->getIsPublic(),
            is_optimized: isset($data['is_optimized']) ? $data['is_optimized'] : $existing->getIsOptimized(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
