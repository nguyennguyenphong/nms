<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;

class CreateMediaFolderUseCase extends BaseUseCase
{
    public function __construct(
        protected MediaFolderService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): MediaFolderEntity
    {
        $authId = $this->resolveAuthId();

        $entity = MediaFolderEntity::create(
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            path: isset($data['path']) ? (string) $data['path'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
