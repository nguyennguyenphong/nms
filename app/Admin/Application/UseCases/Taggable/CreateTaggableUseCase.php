<?php

namespace App\Admin\Application\UseCases\Taggable;

use App\Admin\Domain\Entities\Taggable as TaggableEntity;
use App\Admin\Services\Taggable\TaggableService;

class CreateTaggableUseCase
{
    protected TaggableService $service;

    public function __construct(TaggableService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TaggableEntity
    {
        $entity = TaggableEntity::create(
            tag_id: isset($data['tag_id']) ? $data['tag_id'] : null,
            taggable_type: isset($data['taggable_type']) ? $data['taggable_type'] : null,
            taggable_id: isset($data['taggable_id']) ? $data['taggable_id'] : null
        );

        return $this->service->create($entity);
    }
}
