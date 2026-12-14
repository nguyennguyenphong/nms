<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;

class UpdateMediaFolderUseCase extends BaseUseCase
{
    public function __construct(
        protected MediaFolderService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): MediaFolderEntity
    {
        $existing = $this->service->findById($id);
        $entity = MediaFolderEntity::update(
            id: $existing->getId(),
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : $existing->getParentId(),
            name: isset($data['name']) ? (string) $data['name'] : $existing->getName(),
            slug: isset($data['slug']) ? (string) $data['slug'] : $existing->getSlug(),
            path: isset($data['path']) ? (string) $data['path'] : $existing->getPath(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
