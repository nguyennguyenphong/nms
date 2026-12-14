<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

class CreateTaggableUseCase extends BaseUseCase
{
    public function __construct(protected TaggableService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TaggableEntity
    {
        $entity = TaggableEntity::create(
            tagId: isset($data['tag_id']) ? (int) $data['tag_id'] : null,
            taggableType: isset($data['taggable_type']) ? (string) $data['taggable_type'] : null,
            taggableId: isset($data['taggable_id']) ? (int) $data['taggable_id'] : null
        );

        return $this->service->create($entity);
    }
}
