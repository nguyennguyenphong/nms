<?php

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use Illuminate\Support\Facades\Auth;

class UpdateMediaFolderUseCase
{
    protected MediaFolderService $service;

    public function __construct(MediaFolderService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): MediaFolderEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = MediaFolderEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            parent_id: isset($data['parent_id']) ? $data['parent_id'] : $existing->getParentId(),
            name: isset($data['name']) ? $data['name'] : $existing->getName(),
            slug: isset($data['slug']) ? $data['slug'] : $existing->getSlug(),
            path: isset($data['path']) ? $data['path'] : $existing->getPath(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
