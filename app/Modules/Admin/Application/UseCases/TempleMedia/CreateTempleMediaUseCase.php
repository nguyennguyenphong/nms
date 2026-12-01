<?php

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleMediaUseCase
{
    protected TempleMediaService $service;

    public function __construct(TempleMediaService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleMediaEntity
    {
        $entity = TempleMediaEntity::create(
            code: (string) Str::uuid7(),
            folder_id: isset($data['folder_id']) ? $data['folder_id'] : null,
            disk: isset($data['disk']) ? $data['disk'] : null,
            path: isset($data['path']) ? $data['path'] : null,
            url: isset($data['url']) ? $data['url'] : null,
            thumbnail_url: isset($data['thumbnail_url']) ? $data['thumbnail_url'] : null,
            file_name: isset($data['file_name']) ? $data['file_name'] : null,
            original_name: isset($data['original_name']) ? $data['original_name'] : null,
            mime_type: isset($data['mime_type']) ? $data['mime_type'] : null,
            extension: isset($data['extension']) ? $data['extension'] : null,
            size: isset($data['size']) ? $data['size'] : null,
            width: isset($data['width']) ? $data['width'] : null,
            height: isset($data['height']) ? $data['height'] : null,
            duration: isset($data['duration']) ? $data['duration'] : null,
            alt_text: isset($data['alt_text']) ? $data['alt_text'] : null,
            title: isset($data['title']) ? $data['title'] : null,
            caption: isset($data['caption']) ? $data['caption'] : null,
            conversions: isset($data['conversions']) ? $data['conversions'] : null,
            is_public: isset($data['is_public']) ? $data['is_public'] : null,
            is_optimized: isset($data['is_optimized']) ? $data['is_optimized'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
