<?php

namespace App\Admin\Application\UseCases\Taggable;

use App\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Admin\Services\Taggable\TaggableService;

class UpdateTaggableUseCase
{
    protected TaggableService $service;

    public function __construct(TaggableService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): TaggableEntity
    {
        $existing = $this->service->findById($id);
        $entity = TaggableEntity::update(
            id: $existing->getId(),
            tag_id: isset($data['tag_id']) ? $data['tag_id'] : $existing->getTagId(),
            taggable_type: isset($data['taggable_type']) ? $data['taggable_type'] : $existing->getTaggableType(),
            taggable_id: isset($data['taggable_id']) ? $data['taggable_id'] : $existing->getTaggableId()
        );

        return $this->service->update($entity);
    }
}
