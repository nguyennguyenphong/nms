<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

class UpdateTaggableUseCase extends BaseUseCase
{
    public function __construct(protected TaggableService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TaggableEntity
    {
        $existing = $this->service->findById($id);
        $entity = TaggableEntity::update(
            id: $existing->getId(),
            tagId: isset($data['tag_id']) ? (int) $data['tag_id'] : $existing->getTagId(),
            taggableType: isset($data['taggable_type']) ? (string) $data['taggable_type'] : $existing->getTaggableType(),
            taggableId: isset($data['taggable_id']) ? (int) $data['taggable_id'] : $existing->getTaggableId()
        );

        return $this->service->update($entity);
    }
}
